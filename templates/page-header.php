<?php if ( ! defined( 'ABSPATH' ) ) { exit; } ?>

<?php if( have_rows('titulo_paginas', get_queried_object_id()) ): ?>
    <?php while ( have_rows('titulo_paginas', get_queried_object_id()) ) : the_row(); ?>
        <?php $mostrar_titulo = get_sub_field('mostrar_titulo_paginas'); ?>
        <?php if($mostrar_titulo != 'No mostrar'): ?>
            <div class="box mx-a mt-30 px-15">
                <div class="d-f fxw-w ai-c m-ng-15">
                    <div class="col-12 px-15">
                        <?php if($mostrar_titulo == 'Por defecto'): ?>
                            <h1 class="fz-32 fz-sm-38 fz-md-42 fz-lg-48 fz-xl-52 fz-xxl-60 c-black fw-600">
                                <?php echo get_the_title(); ?>
                            </h1>
                        <?php else: ?>
                            <?php 
                                $etiqueta = get_sub_field('etiqueta');
                                $destacados = explode(',', get_sub_field('texto_destacado'));
                                $texto = get_sub_field('texto');
                            ?>
                            <?php if ( !empty($texto) ): ?>
                                <?php 
                                    $mostrar_acf = true;
                                    foreach ($destacados as $destacado) {
                                        $destacado = trim($destacado);
                                        if (!empty($destacado)) {
                                            $texto = preg_replace('/' . preg_quote($destacado, '/') . '/i', '<span class="c-red">' . $destacado . '</span>', $texto);
                                        }
                                    }
                                ?>
                                <<?php echo $etiqueta; ?> class="fz-32 fz-sm-38 fz-md-42 fz-lg-48 fz-xl-52 fz-xxl-60 c-black fw-600">
                                    <?php echo $texto; ?>
                                </<?php echo $etiqueta; ?>>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="pb-30"></div>
        <?php endif; ?>
    <?php endwhile; ?>
<?php endif; ?>
        