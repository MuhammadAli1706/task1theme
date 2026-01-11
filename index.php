 <?php get_header(); ?>
    <main>
        <?php $quote_index = 0; ?>

        <section class="py-24 sm:py-28">
            <?php
                $heros_query = new WP_Query( array(
                'post_type'   => 'heros',
                'numberposts' => 1,
                'post_status' => 'publish',
                'orderby' => 'menu_order',
                ) );

            if ($heros_query->have_posts()) {
            $heros_query->the_post();
            $blocks = parse_blocks( get_the_content() );
            ?>
            <div class="container mx-auto">
                <div class="py-10 flex flex-col items-center text-center opacity-100">
                    <h1 class="mt-10 mb-3 text-4xl font-bold sm:text-5xl md:text-6xl lg:text-7xl xl:text-8xl"><?php the_title(); ?></h1>
                    <div class="mt-5 mb-3 text-4xl font-bold sm:text-5xl md:text-6xl lg:text-7xl xl:text-8xl">
                        <h2>
                        <?php
                        $paraCount = 0;
                        foreach ( $blocks as $block ) {
                            if ( $block['blockName'] === 'core/heading') {
                                echo $block['innerHTML'];
                            }
                        }
                        ?>
                        </h2>
                    </div>
                    <?php
                    foreach ( $blocks as $block ) {
                        if ( $block['blockName'] === 'core/paragraph') {
                            $paraCount++;
                            if ($paraCount == 1) { ?>
                                <div class="mt-1 mb-2 text-lg font-normal">
                                    <p>
                                    <?php echo $block['innerHTML'];?>
                                    </p>
                                </div>
                            <?php }

                            elseif ($paraCount == 2){ ?>
                                <div class="bg-gray-950 text-white w-20 mt-1 mx-auto block px-4 py-2 rounded-lg ">
                                    <button>
                                    <?php echo $block['innerHTML']; ?>
                                    </button>
                                </div>
                            <?php 
                            } 
                        } 
                    }
                    ?>
                </div>
            </div>
            <?php
            }
            wp_reset_postdata();
            ?>
        </section>

        <section id="services" class="py-24 sm:py-28">
            <?php
                $services_query = new WP_Query( array(
                'post_type'   => 'services',
                'numberposts' => -1,
                'post_status' => 'publish',
                'orderby' => 'menu_order',
                ) );
            ?>

            <div class="container mx-auto">
                <div class="flex flex-wrap items-start px-10">
                    <?php while ($services_query->have_posts()) : $services_query->the_post(); 
                        $thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'medium');
                        $has_image = $thumbnail && has_post_thumbnail();
                    ?>
                    <div class="mb-10 px-2.5 lg:mb-0 w-full lg:w-1/3 flex items-center flex-row lg:flex-col opacity-40 hover:opacity-100 transition-opacity duration-300">
                        <?php if ($has_image) : ?>
                            <img src="<?php echo $thumbnail; ?>" class="object-cover object-center w-1/2 lg:w-full rounded-xl" alt="Dhikr">
                        <?php endif; ?>
                        <div class="w-1/2 lg:w-full pl-10 lg:pl-0">
                            <h3 class="lg:mt-4 font-semibold md:text-xl lg:text-2xl xl:text-3xl"><?php the_title(); ?></h3>
                            <p class="font-light sm:my-1 md:my-2 lg:text-base lg:my-3 xl:text-xl xl:my-4"><?php echo wp_trim_words(get_the_content()); ?></p>
                        </div>
                    </div>
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            </div>
        </section>

        <section class="py-24 sm:py-28">
        <?php
        $quote_query = new WP_Query(array(
            'post_type'     => 'quotes',
            'posts_per_page' => 1,
            'post_status'   => 'publish',
            'orderby'       => 'menu_order',
            'order'         => 'ASC',
            'offset'        => $quote_index,
        ));
        if ($quote_query->have_posts()) {
            $quote_query->the_post();
            ?>
            <div class="container mx-auto">
                <div class="relative flex flex-col text-center items-center">
                    <h1 class="text-xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-bold"><?php the_title(); ?></h1>
                    <h2 class="mt-2 sm:text-lg sm:mt-4 md:text-xl md:mt-6 lg:text-2xl lg:mt-8 xl:text-3xl xl:mt-10 font-bold text-slate-600">
                        <?php echo wp_trim_words(get_the_content()); ?>
                    </h2>
                </div>
            </div>
            <?php
            $quote_index++;
        }
        wp_reset_postdata();
        ?>
        </section>
        
        <section id="murshids" class="py-24 sm:py-28">
            <?php
            $murshids_query = new WP_Query(array(
                'post_type'      => 'murshids',
                'posts_per_page' => 2,
                'post_status'    => 'publish',
                'orderby'        => 'menu_order',
                'order'          => 'ASC',
            ));
            $murshid_count = 0;
            ?>
            <div class="container mx-auto">
                <div class="flex-wrap">
                    <?php while ($murshids_query->have_posts()) : $murshids_query->the_post(); 
                        $murshid_count++;
                        $thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'medium');
                        $has_image = $thumbnail && has_post_thumbnail();
                    ?>
                    
                    <?php if ($murshid_count === 1) :?>
                    <div class="flex flex-col items-center md:flex md:flex-row md:items-center md:justify-center py-10 opacity-40 hover:opacity-100 transition-opacity duration-300">
                        <div class="flex-col w-1/2">
                            <h1 class="font-bold md:text-base lg:text-2xl xl:text-4xl"><?php the_title(); ?></h1>
                            <p class="mt-2 sm:mt-4 md:mt-6 lg:text-base lg:mt-8 xl:text-xl xl:mt-10 text-balance font-medium text-slate-600">
                                <?php echo wp_trim_words(get_the_content(), 1000); ?>
                            </p>
                        </div>
                        <div class="py-10 md:pl-5 w-1/3 h-1/3 lg:w-1/2 lg:h-1/2">
                            <?php if ($has_image) : ?>
                                <img class="rounded-xl h-full w-full object-cover object-center" src="<?php echo $thumbnail; ?>" alt="<?php the_title(); ?>">
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <?php elseif ($murshid_count === 2) :?>
                    <div class="flex flex-col items-center md:flex md:flex-row md:items-center md:justify-center py-10 opacity-40 hover:opacity-100 transition-opacity duration-300">
                        <?php if ($has_image) : ?>
                            <img class="py-10 pr-0 rounded-xl md:pr-5 w-1/3 h-1/3 lg:w-1/2 lg:h-1/2 order-2 md:order-1 object-cover object-center" src="<?php echo $thumbnail; ?>" alt="<?php the_title(); ?>">
                        <?php endif; ?>
                        <div class="order-1 md:order-2 flex-col w-1/2">
                            <h1 class="font-bold md:text-base lg:text-2xl xl:text-4xl"><?php the_title(); ?></h1>
                            <p class="mt-2 sm:mt-4 md:mt-6 lg:text-base lg:mt-8 xl:text-xl xl:mt-10 text-balance font-medium text-slate-600">
                                <?php echo wp_trim_words(get_the_content(), 1000); ?>
                            </p>
                        </div>
                    </div>
                    <?php endif; ?>              
                    <?php endwhile; wp_reset_postdata(); ?>
                </div>
            </div>
        </section>

        <section class="py-24 sm:py-28">
        <?php
        $quote_query = new WP_Query(array(
            'post_type'     => 'quotes',
            'posts_per_page' => 1,
            'post_status'   => 'publish',
            'orderby'       => 'menu_order',
            'order'         => 'ASC',
            'offset'        => $quote_index,
        ));
        if ($quote_query->have_posts()) {
            $quote_query->the_post();
            ?>
            <div class="container mx-auto">
                <div class="relative flex flex-col text-center items-center">
                    <h1 class="text-xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl font-bold"><?php the_title(); ?></h1>
                    <h2 class="mt-2 sm:text-lg sm:mt-4 md:text-xl md:mt-6 lg:text-2xl lg:mt-8 xl:text-3xl xl:mt-10 font-bold text-slate-600">
                        <?php echo wp_trim_words(get_the_content()); ?>
                    </h2>
                </div>
            </div>
            <?php
            $quote_index++;
        }
        wp_reset_postdata();
        ?>
        </section>

        <section id="events" class="py-24 sm:py-28">
            <?php
            $events_query = new WP_Query(array(
                'post_type'      => 'events',
                'posts_per_page' => 3,
                'post_status'    => 'publish',
                'orderby'        => 'menu_order',
                'order'          => 'ASC',
            ));
            ?>
            <div class="container mx-auto">
                <?php $events_count = 0; ?>
                <?php while ($events_query->have_posts()) : $events_query->the_post(); 
                    $events_count++;
                    $thumbnail = get_the_post_thumbnail_url(get_the_ID(), 'medium');
                    $has_image = $thumbnail && has_post_thumbnail();
                ?>
                
                <?php if ($events_count === 1) : ?>
                <div class="flex flex-col items-center md:items-start lg:flex lg:flex-row lg:px-10">
                    <div class="flex flex-col w-1/2 order-2 pr-0 pt-5 lg:pt-0 lg:pr-5 lg:order-1">
                        <div class="bg-gray-100 rounded-xl mb-5 opacity-40 hover:opacity-100 transition-opacity duration-300">
                            <h2 class="mt-2 sm:pt-2 sm:pl-5 md:text-xl md:pt-3 md:pl-5 lg:text-2xl lg:pt-4 lg:pl-5 xl:text-3xl xl:pt-5 xl:pl-5 font-bold pt-2 pl-2"><?php the_title(); ?></h2>
                            <p class="text-base sm:px-5 sm:pb-7 md:px-5 md:pb-8 lg:text-base lg:px-5 lg:pb-9 lg:pt-1 xl:text-xl xl:px-5 xl:pb-10 xl:pt-2 font-medium text-slate-600 px-1 pb-6"><?php echo wp_trim_words(get_the_content()); ?></p>
                            <?php if ($has_image) : ?>
                                <img class="w-full rounded-b-xl" src="<?php echo $thumbnail; ?>" alt="<?php the_title(); ?>">
                            <?php endif; ?>
                        </div>
                    </div>
                
                <?php elseif ($events_count === 2) : ?>
                <div class="flex flex-col w-1/2 order-2 pr-0 pt-5 lg:pt-0 lg:pr-5 lg:order-1">
                    <div class="bg-gray-100 rounded-xl opacity-40 hover:opacity-100 transition-opacity duration-300">
                        <h2 class="mt-2 sm:pt-2 sm:pl-5 md:text-xl md:pt-3 md:pl-5 lg:text-2xl lg:pt-4 lg:pl-5 xl:text-3xl xl:pt-5 xl:pl-5 font-bold pt-2 pl-2"><?php the_title(); ?></h2>
                        <p class="text-base sm:px-5 sm:pb-7 md:px-5 md:pb-8 lg:text-base lg:px-5 lg:pb-9 lg:pt-1 xl:text-xl xl:px-5 xl:pb-10 xl:pt-2 font-medium text-slate-600 px-1 pb-6"><?php echo wp_trim_words(get_the_content(), 1000); ?></p>
                    </div>
                </div>
                
                <?php elseif ($events_count === 3) : ?>
                <div class="bg-gray-100 rounded-xl w-1/2 lg:pl-5 order-1 lg:order-2 opacity-40 hover:opacity-100 transition-opacity duration-300">
                    <h2 class="mt-2 sm:pt-2 sm:pl-5 md:text-xl md:pt-3 md:pl-5 lg:text-2xl lg:pt-4 lg:pl-5 xl:text-3xl xl:pt-5 xl:pl-5 font-bold pt-2 pl-2"><?php the_title(); ?></h2>
                    <p class="text-base sm:px-5 sm:pb-7 md:px-5 md:pb-8 lg:text-base lg:px-5 lg:pb-9 lg:pt-1 xl:text-xl xl:px-5 xl:pb-10 xl:pt-2 font-medium text-slate-600 px-1 pb-6"><?php echo wp_trim_words(get_the_content()); ?></p>
                    <?php if ($has_image) : ?>
                        <img class="w-full rounded-b-xl" src="<?php echo $thumbnail; ?>" alt="<?php the_title(); ?>">
                    <?php endif; ?>
                </div>
                <?php endif; ?>  
                <?php endwhile; wp_reset_postdata(); ?>
            </div>
        </section>

        <?php
        $posts = get_posts( array(
            'numberposts' => 1,
            'post_type'   => 'post',
            'post_status' => 'publish',
        ) );

        ?>


        <section class="py-20">
            <div class="container mx-auto">

            
           <?php if ( $posts ) {
            foreach ( $posts as $post ) {
            setup_postdata( $post ); ?>



                <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        
        
            <?php
                }
            wp_reset_postdata();
                    }
            ?>


            </div>
        </section>
    </main>
<?php get_footer(); ?>