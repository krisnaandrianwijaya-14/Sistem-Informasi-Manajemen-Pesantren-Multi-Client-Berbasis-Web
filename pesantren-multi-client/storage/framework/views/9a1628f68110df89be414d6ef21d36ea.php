<?php if (isset($component)) { $__componentOriginalfc77dde55ab1b3cb21b8dca74350553e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfc77dde55ab1b3cb21b8dca74350553e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'platform::components.layouts.admin','data' => ['title' => 'Pengguna Platform']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('platform::layouts.admin'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Pengguna Platform']); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('platform::manage-users', []);

$__keyOuter = $__key ?? null;

$__key = null;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-3162863321-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfc77dde55ab1b3cb21b8dca74350553e)): ?>
<?php $attributes = $__attributesOriginalfc77dde55ab1b3cb21b8dca74350553e; ?>
<?php unset($__attributesOriginalfc77dde55ab1b3cb21b8dca74350553e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfc77dde55ab1b3cb21b8dca74350553e)): ?>
<?php $component = $__componentOriginalfc77dde55ab1b3cb21b8dca74350553e; ?>
<?php unset($__componentOriginalfc77dde55ab1b3cb21b8dca74350553e); ?>
<?php endif; ?>
<?php /**PATH D:\ServBay\www\pesantren-multi-client\app\Modules\Platform/resources/views/users.blade.php ENDPATH**/ ?>