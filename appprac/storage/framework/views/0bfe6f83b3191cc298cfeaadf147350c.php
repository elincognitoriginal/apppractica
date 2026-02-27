

<?php $__env->startSection('title', 'Panel'); ?>

<?php $__env->startSection('content'); ?>

<div class="text-center mb-5">
    <img src="<?php echo e(asset('images/maincra.jpg')); ?>" 
         class="img-fluid" >
    
    <h2 class="mt-4">Bienvenido</h2>
    <p>Esta es mi página principal del panel.</p>
</div>

<div class="container">
    <div class="row text-center">

        <div class="col-md-4 mb-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">Yo:</h5>
                    <p class="card-text">
                        Me llamo Angel Santiago Figueroa Romero y estudio ingenieria de software.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">Juego:</h5>
                    <p class="card-text">
                        El juego de la imagen es Minecraft.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">Esta practica:</h5>
                    <p class="card-text">
                        En esta practica no traje mi cargador de laptop y termine instalando PHP, Composer, Git, etc en una pc nueva.
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\UES UAM\laravel\appprac\resources\views/panel.blade.php ENDPATH**/ ?>