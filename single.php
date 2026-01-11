<?php get_header();?>


<section class="py-10">
    <div class="container mx-auto">
        <h1 class="text-4xl font-bold"><?php the_title();?></h1>

        <div class="">
        <?php the_content();?>
        </div>
    </div>
</section>


<?php get_footer();?>