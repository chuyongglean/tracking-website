<div>
    <?php if(Session::has('error')): ?>
        <div class="row">
            <div class="col-lg-12">
                <div class="alert alert-group alert-danger alert-icon alert-dismissible fade show" role="alert">
                    <div class="alert-group-prepend">
                        <span class="alert-group-icon text-">
                            <i class="far fa-thumbs-down"></i>
                        </span>
                    </div>
                    <div class="alert-content">
                        <?php echo e(Session::get('error')); ?>

                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<div>
  <?php /**PATH G:\GOOD SCRIPTS\Roddy Shipments V2\Roddy Shipments\Roddy Shipments v2.1.0\resources\views/components/danger-alert.blade.php ENDPATH**/ ?>