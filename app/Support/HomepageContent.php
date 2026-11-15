<?php

namespace App\Support;

use App\Models\Content;
use App\Models\Images;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\HtmlString;

/**
 * Resolves the home page's editable text and images.
 *
 * Reads the registry in config/homepage.php for the shipped defaults and the
 * contents / images tables for whatever an admin has since changed. Both
 * tables are keyed by the registry's own field name in their ref_key column,
 * so a slot is nothing more than an agreed string.
 *
 * Shared with every view as $hp by AppServiceProvider. Both tables are read
 * once per request, on first use: a page that never touches $hp costs nothing,
 * and one that fills a marquee costs the same two queries as one that does not.
 */
class HomepageContent
{
    /** @var array<string,string>|null ref_key => stored value */
    private ?array $text = null;

    /** @var array<string,object>|null ref_key => images row */
    private ?array $images = null;

    /** Absolute paths already stat'ed for the cache busting query. */
    private array $stamps = [];

    /**
     * The stored value for a field, or the registry default when an admin has
     * not changed it.
     */
    public function text(string $key): string
    {
        $stored = $this->stored($key);

        return $stored ?? (string) $this->field($key, 'default', '');
    }

    /**
     * The same value with its line breaks turned into <br>, for the headings
     * whose shape is part of the design. Escaped first, so an admin typing
     * markup gets text rather than markup.
     */
    public function lines(string $key, string $breakClass = ''): HtmlString
    {
        // Some of these breaks are wanted only above a breakpoint, where the
        // line is long enough to need one, so the caller can class the <br>.
        // A classed break gets a real space in front of it: where the class
        // hides the <br>, nothing else separates the last word of one line
        // from the first of the next, so the stats heading read "yourbusiness"
        // on a phone. Where the <br> shows, the space at the line end is
        // collapsed and changes nothing.
        $break = $breakClass === '' ? '<br>' : ' <br class="' . e($breakClass) . '">';

        $text = str_replace("\r\n", "\n", $this->text($key));

        return new HtmlString(str_replace("\n", $break, e($text)));
    }

    /**
     * What the admin form should show: the stored value if there is one,
     * otherwise the default it would fall back to.
     */
    public function value(string $key): string
    {
        return $this->text($key);
    }

    /** Whether this field has been changed from what the page shipped with. */
    public function isOverridden(string $key): bool
    {
        if ($this->field($key, 'type') === 'image') {
            // A row with no upload is an edited description, which is still a
            // change from what shipped and still something Reset undoes.
            return isset($this->images()[$key]);
        }

        return $this->stored($key) !== null;
    }

    /**
     * An image slot resolved to everything the <picture> needs:
     *
     *   src     the <img> fallback, always a real file
     *   sources mime => url for the better formats, in preference order
     *   alt     admin's alt text, else the registry's
     *   exists  false when neither an upload nor a bundled file is present,
     *           which the services rail uses to show its "Photo to come" card
     *   focus   object-position for phones, from the registry's phone_focus,
     *           or '' (centred). Bundled artwork only: the registry knows
     *           where the subject sits in its own photo, not in an upload.
     *
     * An uploaded file is one format only, so 'sources' is empty for it: the
     * browser simply takes the <img>.
     */
    public function image(string $key): array
    {
        $alt = (string) $this->field($key, 'alt', '');

        if ($path = $this->uploadedPath($key)) {
            $row = $this->images()[$key] ?? null;
            $title = $row && $row->title !== null && $row->title !== '' ? $row->title : null;

            return [
                'src'     => $this->version(base_path('storage/app/public/' . $path), asset('storage/app/public/' . $path)),
                'sources' => [],
                'alt'     => $title ?? $alt,
                'exists'  => true,
                'focus'   => '',
            ];
        }

        // No upload: the bundled artwork, but still the admin's description of
        // it if they have written one, so the alt text of a default picture can
        // be corrected without replacing the picture.
        if ($row = $this->images()[$key] ?? null) {
            if ($row->title !== null && $row->title !== '') {
                $alt = $row->title;
            }
        }

        $base = (string) $this->field($key, 'default', '');
        $ext  = (string) $this->field($key, 'ext', 'jpg');
        $file = $base . '.' . $ext;

        $sources = [];
        foreach ((array) $this->field($key, 'sources', []) as $mime => $format) {
            // Only offer a format that is actually on disk: an unmatched
            // <source> is a broken image in every browser that understands it.
            if (is_file(base_path($base . '.' . $format))) {
                $sources[$mime] = $this->version(base_path($base . '.' . $format), asset($base . '.' . $format));
            }
        }

        return [
            'src'     => $this->version(base_path($file), asset($file)),
            'sources' => $sources,
            'alt'     => $alt,
            'exists'  => is_file(base_path($file)),
            'focus'   => (string) $this->field($key, 'phone_focus', ''),
        ];
    }

    /** The registry, for the admin form. */
    public function sections(): array
    {
        return (array) config('homepage.sections', []);
    }

    /** One field's registry entry. */
    public function definition(string $key): array
    {
        foreach ($this->sections() as $section) {
            if (isset($section['fields'][$key])) {
                return $section['fields'][$key];
            }
        }

        return [];
    }

    /**
     * Every field name in the registry, so the controller can reject a key
     * that was not declared rather than writing whatever was posted.
     */
    public function keys(): array
    {
        $keys = [];
        foreach ($this->sections() as $section) {
            foreach (array_keys($section['fields'] ?? []) as $key) {
                $keys[] = $key;
            }
        }

        return $keys;
    }

    /** Forget the cached rows after the admin screen has written to them. */
    public function flush(): void
    {
        $this->text = null;
        $this->images = null;
        $this->stamps = [];
    }

    // ---------------------------------------------------------------- private

    private function field(string $key, string $prop, $fallback = null)
    {
        return $this->definition($key)[$prop] ?? $fallback;
    }

    /** The stored text for a field, or null when there is none. */
    private function stored(string $key): ?string
    {
        $value = $this->texts()[$key] ?? null;

        // An admin clearing a field back to empty is stored as '', which is a
        // deliberate choice and not the same as never having set it.
        return $value === null ? null : (string) $value;
    }

    /** The uploaded file for an image slot, if one exists on disk. */
    private function uploadedPath(string $key): ?string
    {
        $row = $this->images()[$key] ?? null;

        if (!$row || !$row->img_path) {
            return null;
        }

        // A row whose file has gone missing falls back to the bundled default
        // rather than rendering a broken image.
        return is_file(base_path('storage/app/public/' . $row->img_path)) ? $row->img_path : null;
    }

    private function texts(): array
    {
        if ($this->text === null) {
            $this->text = $this->rows(Content::class, fn ($row) => $row->description);
        }

        return $this->text;
    }

    private function images(): array
    {
        if ($this->images === null) {
            $this->images = $this->rows(Images::class, fn ($row) => $row);
        }

        return $this->images;
    }

    /**
     * ref_key => value for one of the two tables. Wrapped because the home page
     * has to render during an install, before these tables exist.
     */
    private function rows(string $model, callable $pick): array
    {
        try {
            $table = (new $model)->getTable();

            if (!Schema::hasTable($table)) {
                return [];
            }

            $out = [];
            foreach ($model::all() as $row) {
                if ($row->ref_key) {
                    $out[$row->ref_key] = $pick($row);
                }
            }

            return $out;
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * URL of a bundled brand file (logo.svg, logo-light.svg) with its
     * modification time appended. The wordmark has been redrawn under the
     * same filename, and the host sends a week-long cache header, so a plain
     * asset() URL left returning visitors on the old mark.
     */
    public function logo(string $file = 'logo.svg'): string
    {
        $relative = 'temp/custom/images/' . $file;

        return $this->version(base_path($relative), asset($relative));
    }

    /**
     * Appends the file's modification time to its URL. Uploads reuse a slot's
     * name, and the bundled art has been re-encoded under the same filename
     * more than once, so without this a browser keeps serving the old picture.
     */
    private function version(string $absolute, string $url): string
    {
        if (!array_key_exists($absolute, $this->stamps)) {
            $this->stamps[$absolute] = is_file($absolute) ? (string) filemtime($absolute) : null;
        }

        $stamp = $this->stamps[$absolute];

        return $stamp === null ? $url : $url . '?v=' . $stamp;
    }
}
