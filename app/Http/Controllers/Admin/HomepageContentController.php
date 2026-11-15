<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\Images;
use App\Support\HomepageContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * Settings > Home page.
 *
 * Every field on this screen is declared in config/homepage.php, and this
 * controller only ever writes a key that appears there: whatever is posted is
 * checked against the registry rather than trusted, so a hand-made form cannot
 * seed rows the page will never read.
 *
 * Text lands in the contents table and pictures in the images table, both keyed
 * by the field name in ref_key. Deleting the row is what "reset" means, which
 * is why a field the admin has never touched has no row at all.
 */
class HomepageContentController extends Controller
{
    // What an admin may upload. Not the 'image' rule: that rejects SVG, and the
    // partner logos are SVG. Admin-only screen, so the usual caution about SVG
    // carrying script applies to whoever already has the keys to the panel.
    private const IMAGE_RULES = 'required|file|mimes:jpg,jpeg,png,webp,avif,svg|max:4096';

    public function edit(HomepageContent $hp)
    {
        return view('admin.Settings.FrontendSettings.homepage', [
            'title' => 'Home page',
            'hp'    => $hp,
        ]);
    }

    /**
     * Saves one section's text fields. The form posts only the section being
     * edited, so a key missing from the request means "not on this form", never
     * "cleared".
     */
    public function saveText(Request $request, HomepageContent $hp)
    {
        $posted = $request->input('fields', []);

        if (!is_array($posted)) {
            return redirect()->back()->with('error', 'Nothing to save.');
        }

        $saved = 0;

        foreach ($posted as $key => $value) {
            $definition = $hp->definition($key);

            // Unknown key, or an image slot posted as text: ignore it.
            if (!$definition || ($definition['type'] ?? '') === 'image') {
                continue;
            }

            $value = is_string($value) ? trim($value) : '';

            // Normalise the line endings a browser sends (\r\n) so nl2br and
            // the textarea agree on what a line break is.
            $value = str_replace("\r\n", "\n", $value);

            if (mb_strlen($value) > 5000) {
                return redirect()->back()->with('error', 'That is too long for ' . ($definition['label'] ?? $key) . '.');
            }

            Content::updateOrCreate(
                ['ref_key' => $key],
                ['title' => $definition['label'] ?? $key, 'description' => $value],
            );

            $saved++;
        }

        $hp->flush();

        return redirect()->back()->with('success', $saved . ' ' . ($saved === 1 ? 'field' : 'fields') . ' saved.');
    }

    /** Replaces the picture in one image slot. */
    public function saveImage(Request $request, HomepageContent $hp)
    {
        $key = (string) $request->input('key');
        $definition = $hp->definition($key);

        if (!$definition || ($definition['type'] ?? '') !== 'image') {
            return redirect()->back()->with('error', 'Unknown image.');
        }

        $this->validate($request, ['image' => self::IMAGE_RULES]);

        $path = $request->file('image')->store(config('homepage.upload_path', 'homepage'), 'public');

        $row = Images::where('ref_key', $key)->first();

        // Replacing a slot leaves the old upload orphaned otherwise: nothing
        // else ever points at it, and these are full size photographs.
        if ($row && $row->img_path && Storage::disk('public')->exists($row->img_path)) {
            Storage::disk('public')->delete($row->img_path);
        }

        Images::updateOrCreate(
            ['ref_key' => $key],
            [
                'title'       => $this->alt($request, $definition),
                'description' => $definition['label'] ?? $key,
                'img_path'    => $path,
            ],
        );

        $hp->flush();

        return redirect()->back()->with('success', ($definition['label'] ?? 'Image') . ' updated.');
    }

    /** Saves the alt text of an image slot without touching the picture. */
    public function saveAlt(Request $request, HomepageContent $hp)
    {
        $key = (string) $request->input('key');
        $definition = $hp->definition($key);

        if (!$definition || ($definition['type'] ?? '') !== 'image') {
            return redirect()->back()->with('error', 'Unknown image.');
        }

        // Works for a slot still showing its bundled artwork too: the row is
        // created carrying only a description, and the picture keeps coming
        // from the file the page shipped with.
        Images::updateOrCreate(
            ['ref_key' => $key],
            ['title' => $this->alt($request, $definition), 'description' => $definition['label'] ?? $key],
        );

        $hp->flush();

        return redirect()->back()->with('success', 'Description saved.');
    }

    /**
     * Drops the override for one field so the page goes back to what it shipped
     * with. For an image that also removes the uploaded file.
     */
    public function reset(Request $request, HomepageContent $hp)
    {
        $key = (string) $request->input('key');
        $definition = $hp->definition($key);

        if (!$definition) {
            return redirect()->back()->with('error', 'Unknown field.');
        }

        if (($definition['type'] ?? '') === 'image') {
            $row = Images::where('ref_key', $key)->first();

            if ($row) {
                if ($row->img_path && Storage::disk('public')->exists($row->img_path)) {
                    Storage::disk('public')->delete($row->img_path);
                }
                $row->delete();
            }
        } else {
            Content::where('ref_key', $key)->delete();
        }

        $hp->flush();

        return redirect()->back()->with('success', ($definition['label'] ?? 'Field') . ' reset to the original.');
    }

    /** Alt text as posted, falling back to the registry's own description. */
    private function alt(Request $request, array $definition): string
    {
        $alt = trim((string) $request->input('alt', ''));

        return $alt !== '' ? $alt : (string) ($definition['alt'] ?? '');
    }
}
