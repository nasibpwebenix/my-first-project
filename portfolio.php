<?php
// Exit if accessed directly.
if (!defined('ABSPATH')) {
    exit;
}

// Retrieve ACF fields for the current portfolio item.
$theme_template = get_field('theme_template');
$hero_image = get_field('hero_image');
$video_hero = get_field('video_hero');
$hero_video_url = get_field('hero_video_url');
$project_disciplines = get_field('project_disciplines');
$header_text = get_field('header_text');
$body_text = get_field('body_text');
$center_header_text = get_field('center_header_text');
$center_body_text = get_field('center_body_text');
$content_heading_title = get_field('content_heading_title');
$content_body_text = get_field('content_body_text');
$bottom_content_heading_title = get_field('bottom_content_heading_title');
$bottom_content_body_text = get_field('bottom_content_body_text');
$hero_position = get_field('hero_position');
$media_repeater = get_field('media_repeater');
$parallax_section = get_field('parallax_section');
$content_big_image = get_field('content_big_image');
$is_media_slider = get_field('is_media_slider');
$is_media_gallery = get_field('is_media_gallery');
// Load header.
get_header();
?>
<?php /* Dynamic code start*/?>
<div class="singlePage">
<main class="ajaxPage">		
    <!-- Preloader -->
<!--     <div class="preloader-wrap">
        <div class="outer">
            <div class="inner">
                <div class="percentage" id="precent"></div>
                <div class="trackbar">
                    <div class="loadbar"></div>
                </div>
                <div class="headphones"></div>
                <div class="headphones-text">Turn up the volume for the<br>best experience</div>
            </div>
        </div>
    </div> -->
    <!--/Preloader -->    
        
<?php
if($theme_template == 'Neon Dude')
{
    ?>
    <div class="cd-index cd-main-content">
        <!-- Page Content -->
            <div id="page-content" class="dark-content neon-dude">
                <!-- Content Scroll -->
                <div id="content-scroll">
                    <!-- Main -->
                    <div id="main">
                        <!-- Hero Section -->
                        <div id="hero" class="has-image">
                            <div id="hero-styles" class="parallax-onscroll">
                                <div id="hero-caption" class="text-align-center">
                                    <div class="inner">
                                        <!-- Project Disciplines -->
                                        <?php if ($project_disciplines): ?>
                                            <div class="hero-subtitle">
                                                <?php echo esc_html($project_disciplines); ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php
                                        // Dynamic title for the portfolio
                                        $title = get_the_title(); // Replace with your dynamic title source, e.g., from a database or variable

                                        // Split the title into individual characters
                                        $title_chars = str_split($title);
                                        $cut_title='';
                                        foreach ($title_chars as $char) {
                                                $cut_title.=$char;
                                        }
                                        $cleaned_title = str_replace("&#8217;", "'", $cut_title);
                                        $final_title_chars = str_split($cleaned_title);
                                        // Generate the HTML with each character wrapped in a <span>
                                        echo '<div class="hero-title">';
                                        foreach ($final_title_chars as $char1) {
                                                echo '<span>' . htmlspecialchars($char1) . '</span>';                                        
                                        }
                                        echo '</div>';
                                        ?>                            
                                    </div>
                                </div>
                            </div>
                            <a href="#main-content" class="next-slide"></a>
                        </div>
                        <div id="hero-bg-wrapper">
                            <div id="hero-image-parallax">
                                <?php if ($hero_image && $video_hero === 'No'){
                                    ?>
                                    <div id="hero-bg-image" style="background-image:url(<?php echo esc_url($hero_image['url']); ?>)"></div>
                                <?php 
                                
                                }else if ($video_hero === 'Yes' && $hero_video_url){?>
                                <div id="hero-bg-image" style="background-image:url(<?php echo esc_url($hero_image['url']); ?>)">
                                    <div class="hero-video-wrapper">
                                        <video loop muted preload="metadata" class="bgvid">
                                            <source src="<?php echo esc_url($hero_video_url); ?>" type="video/mp4">
                                        </video>
                                    </div>
                                </div>
                                <?php
                                }
                                else{ ?>
                                    <div id="hero-bg-image" style="background-image:url(<?php echo esc_url($hero_image['url']); ?>)"></div>
                                <?php 
                                
                                }?>
                            </div>
                        </div>                         
                        <!--/Hero Section -->   
                            
                        
                        <!-- Main Content -->
                        <div id="main-content">
                            <div id="main-page-content">
                                <!-- Header Text -->
                                <?php if ($header_text && $body_text){?>
                                <!-- Row -->
                                <div class="vc_row row_padding_all sortData">
                                        
                                        <div class="has-animation">
                                            <?php if ($header_text): ?>
                                                <h1 class="has-mask mb-30"><?php echo esc_html($header_text); ?></h1>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="last">
                                            <?php /*<p class="has-animation" data-delay="100">Freedom’s Way National Heritage Area partnered with D&CO to develop the strategy and design for a refreshed brand, new website, wayfinding kiosks, and a microsite in celebration of the 250th anniversary of the American Revolution.</p>
                                        <p class="has-animation" data-delay="200">The goals of the project included raising awareness about the heritage area, clarifying the intent of the organization’s name, refreshing the brand and messaging, and designing an intuitive and interactive guide and online archive.
                                        </p>*/?>                            <!-- Body Text -->
                                        <?php /*if ($body_text): ?>
                                            <p class="has-animation" data-delay="100"><?php echo esc_html($body_text); ?></p>
                                        <?php endif;*/
                                        if ($body_text) {
                                            $data_delay=100;
                                            // Split the text into paragraphs
                                            $paragraphs = explode("\n", esc_html($body_text)); // Splits text by newline character
                                        
                                            // Loop through each paragraph and output with a unique class
                                            foreach ($paragraphs as $index => $paragraph) {
                                                $paragraph = trim($paragraph); // Remove extra spaces or line breaks
                                                if (!empty($paragraph)) {
                                                    // Create a unique class for each paragraph
                                                    echo '<p class="has-animation" data-delay="'.$data_delay.'">' . esc_html($paragraph) . '</p>';
                                                    $data_delay=$data_delay+100;
                                                }
                                            }
                                        }
                                        /*if ($boxy_text) {
                                            $data_delay = 100;
                                        
                                            // Ensure the $boxy_text is treated as HTML and escaped securely
                                            $boxy_text = wp_kses_post($boxy_text);
                                        echo '===>'.$boxy_text.'<===';
                                            // Split the WYSIWYG content into paragraphs based on HTML tags
                                            $paragraphs = explode('</p>', $boxy_text); // Split by closing </p> tags
                                        
                                            // Loop through each paragraph
                                            foreach ($paragraphs as $paragraph) {
                                                $paragraph = trim($paragraph); // Remove any leading or trailing spaces
                                                if (!empty($paragraph)) {
                                                    // Add back the closing </p> tag if it was split
                                                    if (strpos($paragraph, '<p') !== false) {
                                                        $paragraph .= '</p>';
                                                    }
                                        
                                                    // Output the paragraph with a unique class and data-delay
                                                    echo '<p class="has-animation" data-delay="' . $data_delay . '">' . $paragraph . '</p>';
                                                    $data_delay += 100; // Increment delay
                                                }
                                            }
                                        }*/ ?>

                                        </div>
                                    
                                </div>
                                <!--/Row -->
                                <?php
                                }
                                else if($header_text){
                                ?>
                                    <!-- Row -->
                                    <div class="vc_row row_padding_top row_padding_bottom text-align-center small sortData">
                                        <h1 class="has-mask mb-30"><?php echo esc_html($header_text); ?></h1>
                                    </div>
                                    <!--/Row -->
                                <?php
                                }
                                else if ($body_text) {?>
                                <div class="vc_row row_padding_all sortData">
                                    <div class="last"> <?php
                                    $data_delay=100;
                                    // Split the text into paragraphs
                                    $paragraphs = explode("\n", esc_html($body_text)); // Splits text by newline character

                                    // Loop through each paragraph and output with a unique class
                                    foreach ($paragraphs as $index => $paragraph) {
                                        $paragraph = trim($paragraph); // Remove extra spaces or line breaks
                                        if (!empty($paragraph)) {
                                            // Create a unique class for each paragraph
                                            echo '<p class="has-animation" data-delay="'.$data_delay.'">' . esc_html($paragraph) . '</p>';
                                            $data_delay=$data_delay+100;
                                        }
                                    }
                                        ?></div></div><?php
                                }
                                else{?>
                                <div class="vc_row height120"></div><?php 
                                }
                                ?>
                            <?php $paralax_display=0;?>
                            <!-- Parallax Section -->
                            <?php if ($parallax_section): ?>
                                <div class="parallax-section <?php if($paralax_display == 0){?>firstParallax<?php }?>">
                                    <?php 
                                        
                                    foreach ($parallax_section as $parallax_item): ?>
                                        <?php
                                        if($paralax_display == 0)
                                            {?>
                                                <div class="parallax-item">
                                                    <?php if ($parallax_item['parallax_type'] === 'image' && $parallax_item['parallax_image']): ?>
                                                        <div class="vc_row full">
                                                            <figure class="has-animation has-parallax">
                                                                <img src="<?php echo esc_url($parallax_item['parallax_image']['url']); ?>" alt="<?php echo esc_attr($parallax_item['parallax_image']['alt']); ?>">               
                                                                <?php if($parallax_item['parallax_image']['caption']){?> <figcaption><?php echo esc_attr($parallax_item['parallax_image']['caption']); ?></figcaption> <?php }?>
                                                            </figure>
                                                        
                                                        </div>
                                                        
                                                    <?php elseif ($parallax_item['parallax_type'] === 'video' && $parallax_item['parallax_video_url']): ?>
                                                        <div class="vc_row full">
                                                            <figure class="has-animation has-parallax">
                                                                <video controls autoplay muted loop preload="metadata">
                                                                    <source src="<?php echo esc_url($parallax_item['parallax_video_url']); ?>" type="video/mp4">
                                                                    Your browser does not support the video tag.
                                                                </video>
                                                            </figure>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php
                                            
                                            }
                                            else{
                                                break;
                                            }
                                        /*else{
                                            if($paralax_display == 0)
                                            {?>
                                                    <?php if ($parallax_item['parallax_type'] === 'image' && $parallax_item['parallax_image']): ?>
                                                        <!-- Row --> 
                                                        <div class="vc_row row_padding_top row_padding_left row_padding_right full">
                                                            <figure class="has-animation has-parallax">
                                                                <img src="<?php echo esc_url($parallax_item['parallax_image']['url']); ?>" alt="<?php echo esc_attr($parallax_item['parallax_image']['alt']); ?>">               
                                                                <figcaption><?php echo esc_attr($parallax_item['parallax_image']['alt']); ?></figcaption>
                                                            </figure>
                                                        </div>
                                                        <!--/Row -->
                                                    <?php elseif ($parallax_item['parallax_type'] === 'video' && $parallax_item['parallax_video_url']): ?>
                                                        <div class="vc_row row_padding_top row_padding_left row_padding_right full">
                                                            <figure class="has-animation has-parallax">
                                                                <video controls autoplay muted loop preload="metadata">
                                                                    <source src="<?php echo esc_url($parallax_item['parallax_video_url']); ?>" type="video/mp4">
                                                                    Your browser does not support the video tag.
                                                                </video>
                                                            </figure>
                                                        </div>
                                                    <?php endif; ?>
                                                <?php
                                            }
                                            else{
                                                break;
                                            }
                                        }*/

                                        $paralax_display++;?>
                                    
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <?php if($content_heading_title || $content_body_text)
                            {?>
                                <!-- Row -->
                                    <div class="vc_row row_padding_top small sortData">
                                    <h2 class="has-mask"><?php echo esc_html($content_heading_title); ?></h2>
                                    <div class="one_half"></div>
                                    <div class="one_half last">
                                        <?php
                                        if ($content_body_text) {
                                            $data_delay=100;
                                            // Split the text into paragraphs
                                            $paragraphs = explode("\n", $content_body_text); // Splits text by newline character
                                        
                                            // Loop through each paragraph and output with a unique class
                                            foreach ($paragraphs as $index => $paragraph) {
                                                $paragraph = trim($paragraph); // Remove extra spaces or line breaks
                                                if (!empty($paragraph)) {
                                                    // Create a unique class for each paragraph
                                                    echo '<p class="has-animation" data-delay="'.$data_delay.'">'.esc_html($paragraph).'</p>';
                                                    $data_delay=$data_delay+100;
                                                }
                                            }
                                        }?>
                                    </div>
                                </div>
                            <!--/Row -->
                            <?php
                            }
                            ?>
                            <!-- Center Header Text -->
                                <?php if ($center_header_text && $center_body_text){?>
                                <!-- Row -->
                                <div class="vc_row row_padding_top row_padding_left row_padding_right sortData">
                                        
                                        <div class="has-animation">
                                            <?php if ($center_header_text): ?>
                                                <h2 class="has-mask mb-30"><?php echo esc_html($center_header_text); ?></h2>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <div class="last">
                                            <?php /*<p class="has-animation" data-delay="100">Freedom’s Way National Heritage Area partnered with D&CO to develop the strategy and design for a refreshed brand, new website, wayfinding kiosks, and a microsite in celebration of the 250th anniversary of the American Revolution.</p>
                                        <p class="has-animation" data-delay="200">The goals of the project included raising awareness about the heritage area, clarifying the intent of the organization’s name, refreshing the brand and messaging, and designing an intuitive and interactive guide and online archive.
                                        </p>*/?>                            <!-- Body Text -->
                                        <?php /*if ($body_text): ?>
                                            <p class="has-animation" data-delay="100"><?php echo esc_html($body_text); ?></p>
                                        <?php endif;*/
                                        if ($center_body_text) {
                                            $data_delay=100;
                                            // Split the text into paragraphs
                                            $paragraphs = explode("\n", esc_html($center_body_text)); // Splits text by newline character
                                        
                                            // Loop through each paragraph and output with a unique class
                                            foreach ($paragraphs as $index => $paragraph) {
                                                $paragraph = trim($paragraph); // Remove extra spaces or line breaks
                                                if (!empty($paragraph)) {
                                                    // Create a unique class for each paragraph
                                                    echo '<p class="has-animation" data-delay="'.$data_delay.'">' . esc_html($paragraph) . '</p>';
                                                    $data_delay=$data_delay+100;
                                                }
                                            }
                                        }
                                        /*if ($boxy_text) {
                                            $data_delay = 100;
                                        
                                            // Ensure the $boxy_text is treated as HTML and escaped securely
                                            $boxy_text = wp_kses_post($boxy_text);
                                        echo '===>'.$boxy_text.'<===';
                                            // Split the WYSIWYG content into paragraphs based on HTML tags
                                            $paragraphs = explode('</p>', $boxy_text); // Split by closing </p> tags
                                        
                                            // Loop through each paragraph
                                            foreach ($paragraphs as $paragraph) {
                                                $paragraph = trim($paragraph); // Remove any leading or trailing spaces
                                                if (!empty($paragraph)) {
                                                    // Add back the closing </p> tag if it was split
                                                    if (strpos($paragraph, '<p') !== false) {
                                                        $paragraph .= '</p>';
                                                    }
                                        
                                                    // Output the paragraph with a unique class and data-delay
                                                    echo '<p class="has-animation" data-delay="' . $data_delay . '">' . $paragraph . '</p>';
                                                    $data_delay += 100; // Increment delay
                                                }
                                            }
                                        }*/ ?>

                                        </div>
                                    
                                </div>
                                <!--/Row -->
                                <?php
                                }
                                else if($center_header_text){
                                ?>
                                    <!-- Row -->
                                    <div class="vc_row row_padding_top row_padding_bottom text-align-center small sortData">
                                        <h2 class="has-mask"><?php echo esc_html($center_header_text); ?></h2>
                                    </div>
                                    <!--/Row -->
                                <?php
                                }
                                else if ($center_body_text) {?>
                                <div class="vc_row row_padding_top row_padding_left row_padding_right sortData">
                                    <div class="last"> <?php
                                    $data_delay=100;
                                    // Split the text into paragraphs
                                    $paragraphs = explode("\n", esc_html($center_body_text)); // Splits text by newline character

                                    // Loop through each paragraph and output with a unique class
                                    foreach ($paragraphs as $index => $paragraph) {
                                        $paragraph = trim($paragraph); // Remove extra spaces or line breaks
                                        if (!empty($paragraph)) {
                                            // Create a unique class for each paragraph
                                            echo '<p class="has-animation" data-delay="'.$data_delay.'">' . esc_html($paragraph) . '</p>';
                                            $data_delay=$data_delay+100;
                                        }
                                    }
                                        ?></div></div><?php
                                }
                                else{?>
                                <div class="vc_row height120"></div><?php 
                                }
                                ?>

                            <!-- Media Repeater -->
                            <?php if ($media_repeater):
                                
                                if($is_media_slider == "Yes"){?>
                                <!-- Row -->
                                <div class="vc_row row_padding_top has-animation" data-delay="10">
                                    
                                    <div class="container">
                                        
                                        <div class="slider">
                                        <?php foreach ($media_repeater as $media_item):
                                        ?><div class="slide">
                                        <?php if ($media_item['media_type'] === 'image' && $media_item['image']): ?>
                                                        
                                                        <img class="slide"
                                                            src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                            alt="<?php echo esc_attr($media_item['image']['alt']); ?>">
                                                        
                                                    
                                                <?php elseif ($media_item['media_type'] === 'video' && $media_item['video_url']): ?>
                                                        <video controls preload="metadata">
                                                            <source src="<?php echo esc_url($media_item['video_url']); ?>" type="video/mp4">
                                                            Your browser does not support the video tag.
                                                        </video>
                                                    
                                                <?php endif; ?>
                                                </div> 
                                            <?php endforeach; ?>
                                        </div>
                                        
                                    </div>
                                    
                                </div>
                                <!--/Row --><?php
                                }
                                if($is_media_gallery == "Yes"){?>
                                <!-- Row --> 
                                <div class="vc_row full row_padding_all"><?php
                                $total_media_items = count($media_repeater); // Get the total number of items
                                $current_media_index = 0; // Initialize index counter ?>
                                <div class="media-gallery">
                                    <?php foreach ($media_repeater as $media_item):
                                        $current_media_index++; // Increment the counter
                                        $is_last = $current_media_index === $total_media_items; // Check if it's the last loop ?>
                                        <?php 
                                    // $is_slider = $media_item['is_slider'] === 'Yes';
                                        $enable_lightbox = $media_item['enable_lightbox'] === 'Yes'; 
                                        ?>

                                        
                                            <!-- Standard Media Item -->
                                            <div class="one_third <?php echo $is_last ? ' last' : ''; ?>">
                                                <?php if ($media_item['media_type'] === 'image' && $media_item['image']): ?>
                                                    <figure class="has-animation">
                                                        <?php
                                                        if($enable_lightbox)
                                                        {
                                                            ?> <a href="<?php echo esc_url($media_item['image']['url']); ?>" class="image-link"><?php
                                                        }?>
                                                        <img 
                                                            src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                            alt="<?php echo esc_attr($media_item['image']['alt']); ?>" 
                                                            <?php echo $enable_lightbox ? 'data-lightbox="media-gallery"' : ''; ?>>
                                                            <?php
                                                        if($enable_lightbox)
                                                        {
                                                            ?></a><?php
                                                        }?>    
                                                        </figure>
                                                <?php elseif ($media_item['media_type'] === 'video' && $media_item['video_url']): ?>
                                                    <figure class="has-animation">
                                                        <video controls preload="metadata">
                                                            <source src="<?php echo esc_url($media_item['video_url']); ?>" type="video/mp4">
                                                            Your browser does not support the video tag.
                                                        </video>
                                                    </figure>
                                                <?php endif; ?>
                                            </div>
                                    
                                    <?php endforeach; ?>
                                </div>
                                </div><?php
                                }?>
                            
                            <?php endif; ?>
                                
                                <!--/Row -->
                                <!-- Parallax Section -->
                            <?php if ($parallax_section && count($parallax_section) > 1):
                                $paralax_display=0; ?>
                                <div class="parallax-section">
                                    <?php foreach ($parallax_section as $parallax_item): ?>
                                        <?php
                                        if($paralax_display == 1)
                                        {?>
                                            <div class="parallax-item">
                                                <?php if ($parallax_item['parallax_type'] === 'image' && $parallax_item['parallax_image']): ?>
                                                    <div class="vc_row full">
                                                        <figure class="has-animation has-parallax">
                                                            <img src="<?php echo esc_url($parallax_item['parallax_image']['url']); ?>" alt="<?php echo esc_attr($parallax_item['parallax_image']['alt']); ?>">               
                                                            <?php if($parallax_item['parallax_image']['caption']){?> <figcaption><?php echo esc_attr($parallax_item['parallax_image']['caption']); ?></figcaption> <?php }?>
                                                        </figure>
                                                    
                                                    </div>
                                                    
                                                <?php elseif ($parallax_item['parallax_type'] === 'video' && $parallax_item['parallax_video_url']): ?>
                                                    <div class="vc_row full">
                                                        <figure class="has-animation has-parallax">
                                                            <video controls autoplay muted loop preload="metadata">
                                                                <source src="<?php echo esc_url($parallax_item['parallax_video_url']); ?>" type="video/mp4">
                                                                Your browser does not support the video tag.
                                                            </video>
                                                        </figure>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php
                                        
                                        }
                                        else if($paralax_display > 1){
                                            break;
                                        }
                                        $paralax_display++;?>
                                    
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                                <!-- Row --> 
                            
                        <?php if($bottom_content_heading_title || $bottom_content_body_text)
                            {?>
                                <!-- Row -->
                                    <div class="vc_row row_padding_top text-align-center sortData">
                                    <h2 class="has-mask mb-20"><?php echo esc_html($bottom_content_heading_title); ?></h2>
                                    <div class="one_full last">
                                        <?php
                                        if ($bottom_content_body_text) {
                                            $data_delay=100;
                                            // Split the text into paragraphs
                                            $paragraphs = explode("\n", $bottom_content_body_text); // Splits text by newline character
                                        
                                            // Loop through each paragraph and output with a unique class
                                            foreach ($paragraphs as $index => $paragraph) {
                                                $paragraph = trim($paragraph); // Remove extra spaces or line breaks
                                                if (!empty($paragraph)) {
                                                    // Create a unique class for each paragraph
                                                    echo '<p class="has-animation" data-delay="'.$data_delay.'">'.esc_html($paragraph).'</p>';
                                                    $data_delay=$data_delay+100;
                                                }
                                            }
                                        }?>
                                    </div>
                                </div>
                            <!--/Row -->
                            <?php
                            }
                            ?>
                            <?php if ($parallax_section && count($parallax_section) > 2):
                                $paralax_display=0; ?> 
                            <!-- Row --> 
                            <div class="vc_row row_padding_top full">
                            <?php foreach ($parallax_section as $parallax_item): ?>
                                        <?php
                                        if($paralax_display == 2)
                                        {?>
                                        <?php if ($parallax_item['parallax_type'] === 'image' && $parallax_item['parallax_image']): ?>
                                            <figure class="has-animation has-parallax">
                                            <img src="<?php echo esc_url($parallax_item['parallax_image']['url']); ?>" alt="<?php echo esc_attr($parallax_item['parallax_image']['alt']); ?>">               
                                            <?php if($parallax_item['parallax_image']['caption']){?> <figcaption><?php echo esc_attr($parallax_item['parallax_image']['caption']); ?></figcaption> <?php }?>
                                            </figure>
                                            
                                            <?php elseif ($parallax_item['parallax_type'] === 'video' && $parallax_item['parallax_video_url']): ?>
                                                    <div class="vc_row full">
                                                        <figure class="has-animation has-parallax">
                                                            <video controls autoplay muted loop preload="metadata">
                                                                <source src="<?php echo esc_url($parallax_item['parallax_video_url']); ?>" type="video/mp4">
                                                                Your browser does not support the video tag.
                                                            </video>
                                                        </figure>
                                                    </div>
                                                <?php endif; ?><?php
                                        
                                        }
                                        else if($paralax_display > 1){
                                            break;
                                        }
                                        $paralax_display++;?>
                                        <?php endforeach; ?>
                            </div>
                            <!--/Row -->
                            <?php endif; ?>
                            </div>
                            <!--/Main Page Content --> 
                            <?php
                            // Get the next post in the current post type
                            $next_post = get_adjacent_post(false, '', true); // false ensures it's the same post type

                            if (!$next_post) {
                                // If no next post exists, fetch the first post of the same post type
                                $args = array(
                                    'post_type'      => get_post_type(), // Get current post type
                                    'posts_per_page' => 1, // Limit to one post
                                    'orderby'        => 'date',
                                    'order'          => 'ASC', // First post in chronological order
                                    'post_status'    => 'publish',
                                );
                                $first_post_query = new WP_Query($args);
                                if ($first_post_query->have_posts()) {
                                    $first_post_query->the_post();
                                    $next_post = get_post();
                                }
                                wp_reset_postdata(); // Reset query
                            }

                            if ($next_post) :
                                // Get the post data
                                $next_post_title = $next_post->post_title;
                                $next_post_url = get_permalink($next_post->ID);
                                $next_post_thumbnail = get_the_post_thumbnail_url($next_post->ID, 'full'); // Assuming featured image
                                ?>
                                <!-- Project Navigation -->
                                <div id="project-nav" class="dark-content">
                                    <div class="next-project-wrap">
                                        <div class="next-project-image">
                                            <div class="next-project-image-bg" style="background-image:url(<?php echo esc_url($next_post_thumbnail); ?>)">
                                            </div>
                                        </div>
                                        <div class="next-project-title">
                                            <div class="inner">
                                                <div class="main-subtitle has-animation" data-delay="100">
                                                    <div class="subtitle-info">Next Project</div>
                                                    <div class="subtitle-name"><?php echo esc_html($project_disciplines); ?></div>
                                                </div>
                                                <a class="main-title has-animation next-ajax-link-project hide-ball" data-delay="150" data-type="page-transition" href="<?php echo esc_url($next_post_url); ?>">
                                                    <?php
                                                    // Display each letter of the title in a separate span
                                                    $title_chars = str_split($next_post_title);
                                                    foreach ($title_chars as $char) :
                                                        echo '<span>' . esc_html($char) . '</span>';
                                                    endforeach;
                                                    ?>
                                                </a>
                                                <div class="bottomMenu">
                                                    <div class="et_pb_row">
                                                        <div class="et_pb_column ">
                                                            <?php
                                                            // Display the primary menu
                                                            wp_nav_menu(array(
                                                                'menu'           => 'Primary Menu', // Menu name or ID
                                                                'container'      => 'div',
                                                                'container_class'=> 'menu-container',
                                                                'menu_class'     => 'customMenu',
                                                                'fallback_cb'    => false,
                                                            ));
                                                            ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--/Project Navigation -->
                            <?php endif; ?>
                                        
                                    
                        </div>
                        <!--/Main Content --> 
                    </div>
                    <!--/Main --> 
                        
                <footer class="hidden">
                                <div id="footer-container">
                                                                        <div id="backtotop">
                        <div class="parallax-wrap">
                            <div class="parallax-element"><i class="fa fa-angle-up"></i></div>
                        </div>
                    </div>
                            <div class="btTop">Back to top</div>                                                                          
                    </div>
                </footer>
                </div>    
                <!--/Content Scroll -->
            </div>    
        <!--/Page Content -->
    </div>
        <?php
}

else if($theme_template == "The Queen"){
    ?>
    <div class="cd-index cd-main-content">

<!-- Page Content -->
<div id="page-content" class="dark-content the-queen">
      <!-- Content Scroll -->
      <div id="content-scroll">
          <!-- Main -->
            <div id="main">
                <!-- Hero Section -->
                <div id="hero" class="has-image">
                    <div id="hero-styles" class="parallax-onscroll">
                        <div id="hero-caption">
                            <div class="inner">
                                 <!-- Project Disciplines -->
                                 <?php if ($project_disciplines): ?>
                                        <div class="hero-subtitle">
                                            <?php echo esc_html($project_disciplines); ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php
                                    // Dynamic title for the portfolio
                                    $title = get_the_title(); // Replace with your dynamic title source, e.g., from a database or variable

                                    // Split the title into individual characters
                                    $title_chars = str_split($title);
 									$cut_title='';
									foreach ($title_chars as $char) {
 											$cut_title.=$char;
                                    }
 									$cleaned_title = str_replace("&#8217;", "'", $cut_title);
 									$final_title_chars = str_split($cleaned_title);
                                    // Generate the HTML with each character wrapped in a <span>
                                    echo '<div class="hero-title">';
                                    foreach ($final_title_chars as $char1) {
 											echo '<span>' . htmlspecialchars($char1) . '</span>';                                        
                                    }
                                    echo '</div>';
                                    ?>                                 
                            </div>
                        </div>                                 
                    </div>
                    <a href="#main-content" class="next-slide"></a>
                </div>
                <div id="hero-bg-wrapper">
                    <div id="hero-image-parallax">
                        <?php if ($hero_image && $video_hero === 'No'){
                            ?>
                            <div id="hero-bg-image" style="background-image:url(<?php echo esc_url($hero_image['url']); ?>)"></div>
                        <?php 
                        
                        }else if ($video_hero === 'Yes' && $hero_video_url){?>
                            <div class="hero-video-wrapper">
                                    <video loop muted class="bgvid" preload="metadata">
                                        <source src="<?php echo esc_url($hero_video_url); ?>" type="video/mp4">
                                    </video>
                                </div>
                        <?php
                        }
                        else{
                            ?>
                            <div id="hero-bg-image" style="background-image:url(<?php echo esc_url($hero_image['url']); ?>)"></div>
                        <?php 
                        
                        }?>
                    </div>
                </div>                         
                <!--/Hero Section -->   
                     
                
                <!-- Main Content -->
                <div id="main-content">
                    <div id="main-page-content">
                        <?php if ($header_text){?>
                            <!-- Row -->
                            <div class="vc_row row_padding_top row_padding_bottom text-align-center small sortData">
                                <?php if ($header_text): ?>
                                        <h2 class="has-mask"><?php echo esc_html($header_text); ?></h2>
                                    <?php endif; ?> 
                            </div>
                            <!--/Row -->                           
                            <?php
                        }?>
                        <?php $paralax_display=0;?>
                        <?php if ($parallax_section): ?>
                            <?php foreach ($parallax_section as $parallax_item): ?>
                                    <?php
                                    if($paralax_display == 0)
                                    {?>
                                        <!-- Row --> 
                                        <div class="vc_row  full">
                                        <?php if ($parallax_item['parallax_type'] === 'image' && $parallax_item['parallax_image']): ?>                       
                                                <figure class="has-animation has-parallax">
                                                <img src="<?php echo esc_url($parallax_item['parallax_image']['url']); ?>" alt="<?php echo esc_attr($parallax_item['parallax_image']['alt']); ?>">               
                                                <?php if($parallax_item['parallax_image']['caption']){?> <figcaption><?php echo esc_attr($parallax_item['parallax_image']['caption']); ?></figcaption> <?php }?>
                                                </figure>
                                            <?php elseif ($parallax_item['parallax_type'] === 'video' && $parallax_item['parallax_video_url']): ?>
                                                    <div class="vc_row full">
                                                        <figure class="has-animation has-parallax">
                                                            <video controls autoplay muted loop preload="metadata">
                                                                <source src="<?php echo esc_url($parallax_item['parallax_video_url']); ?>" type="video/mp4">
                                                                Your browser does not support the video tag.
                                                            </video>
                                                        </figure>
                                                    </div>
                                                <?php endif; ?>
                                        </div>
                                        <!--/Row --><?php
                                    }
                                    else{
                                        break;
                                    }
                                     $paralax_display++;?>
                                
                                <?php endforeach; ?>
                        <?php endif; ?>
                        <?php if($content_heading_title || $content_body_text)
                        {?>
                            <!-- Row -->
                                <div class="vc_row row_padding_top small sortData">
                               <?php if (!empty($content_heading_title)) : ?>
                                    <h2 class="has-mask mb-20"><?php echo esc_html($content_heading_title); ?></h2>
                                <?php endif; ?>

                                <div class="one_full last">
									<?php
                                    if ($content_body_text) {
                                        $data_delay=100;
                                        // Split the text into paragraphs
                                        $paragraphs = explode("\n", $content_body_text); // Splits text by newline character
                                    
                                        // Loop through each paragraph and output with a unique class
                                        foreach ($paragraphs as $index => $paragraph) {
                                            $paragraph = trim($paragraph); // Remove extra spaces or line breaks
                                            if (!empty($paragraph)) {
                                                // Create a unique class for each paragraph
                                                echo '<p class="has-animation" data-delay="'.$data_delay.'">'.esc_html($paragraph).'</p>';
                                                $data_delay=$data_delay+100;
                                            }
                                        }
                                    }?>
                                </div>
                            </div>
                        <!--/Row -->
                        <?php
                        }
                        ?>
                        <?php if ($parallax_section && count($parallax_section) > 2):
                            $paralax_display=0; ?> 
                        <!-- Row --> 
                        <div class="vc_row row_padding_top row_padding_left row_padding_right full">
                        <?php foreach ($parallax_section as $parallax_item): ?>
                                    <?php
                                    if($paralax_display == 1)
                                    {?>
                                     <?php if ($parallax_item['parallax_type'] === 'image' && $parallax_item['parallax_image']): ?>
                                        <figure class="has-animation has-parallax">
                                        <img src="<?php echo esc_url($parallax_item['parallax_image']['url']); ?>" alt="<?php echo esc_attr($parallax_item['parallax_image']['alt']); ?>">               
                                        <?php if($parallax_item['parallax_image']['caption']){?> <figcaption><?php echo esc_attr($parallax_item['parallax_image']['caption']); ?></figcaption> <?php }?>
                                        </figure>
                                        
                                        <?php elseif ($parallax_item['parallax_type'] === 'video' && $parallax_item['parallax_video_url']): ?>
                                                <div class="vc_row full">
                                                    <figure class="has-animation has-parallax">
                                                        <video controls autoplay muted loop preload="metadata">
                                                            <source src="<?php echo esc_url($parallax_item['parallax_video_url']); ?>" type="video/mp4">
                                                            Your browser does not support the video tag.
                                                        </video>
                                                    </figure>
                                                </div>
                                            <?php endif; ?><?php
                                    
                                    }
                                    else if($paralax_display > 1){
                                        break;
                                    }
                                    $paralax_display++;?>
                                     <?php endforeach; ?>
                        </div>
                        <!--/Row -->
                        <?php endif; ?>

                        
                     <?php if($bottom_content_heading_title || $bottom_content_body_text)
                        {?>
                            <!-- Row -->
                                <div class="vc_row row_padding_top small sortData"> 
                                     <?php if (!empty($bottom_content_heading_title)) : ?>
                                    <h2 class="has-mask mb-20"><?php echo esc_html($bottom_content_heading_title); ?></h2>
                                <?php endif; ?>                                                    
                               
                                <div class="one_full last">
									<?php
                                    if ($bottom_content_body_text) {
                                        $data_delay=100;
                                        // Split the text into paragraphs
                                        $paragraphs = explode("\n", $bottom_content_body_text); // Splits text by newline character
                                    
                                        // Loop through each paragraph and output with a unique class
                                        foreach ($paragraphs as $index => $paragraph) {
                                            $paragraph = trim($paragraph); // Remove extra spaces or line breaks
                                            if (!empty($paragraph)) {
                                                // Create a unique class for each paragraph
                                                echo '<p class="has-animation" data-delay="'.$data_delay.'">'.esc_html($paragraph).'</p>';
                                                $data_delay=$data_delay+100;
                                            }
                                        }
                                    }?>
                                </div>
                            </div>
                        <!--/Row -->
                        <?php
                        }
                        ?>
                        <?php if ($parallax_section && count($parallax_section) > 2):
                            $paralax_display=0; ?> 
                        <!-- Row --> 
                        <div class="vc_row row_padding_top full">
                        <?php foreach ($parallax_section as $parallax_item): ?>
                                    <?php
                                    if($paralax_display == 2)
                                    {?>
                                     <?php if ($parallax_item['parallax_type'] === 'image' && $parallax_item['parallax_image']): ?>
                                        <figure class="has-animation has-parallax">
                                        <img src="<?php echo esc_url($parallax_item['parallax_image']['url']); ?>" alt="<?php echo esc_attr($parallax_item['parallax_image']['alt']); ?>">               
                                        <?php if($parallax_item['parallax_image']['caption']){?> <figcaption><?php echo esc_attr($parallax_item['parallax_image']['caption']); ?></figcaption> <?php }?>
                                        </figure>
                                        
                                        <?php elseif ($parallax_item['parallax_type'] === 'video' && $parallax_item['parallax_video_url']): ?>
                                                <div class="vc_row full">
                                                    <figure class="has-animation has-parallax">
                                                        <video controls autoplay muted loop preload="metadata">
                                                            <source src="<?php echo esc_url($parallax_item['parallax_video_url']); ?>" type="video/mp4">
                                                            Your browser does not support the video tag.
                                                        </video>
                                                    </figure>
                                                </div>
                                            <?php endif; ?><?php
                                    
                                    }
                                    else if($paralax_display > 1){
                                        break;
                                    }
                                    $paralax_display++;?>
                                     <?php endforeach; ?>
                        </div>
                        <!--/Row -->
                        <?php endif; ?>
                    </div>
                    <!--/Main Page Content --> 
                    

                    
                    <!-- Project Navigation --> 
                    <?php
                    // Get the next post in the current post type
                    $next_post = get_adjacent_post(false, '', true); // false ensures it's the same post type

                    if (!$next_post) {
                        // If no next post exists, fetch the first post of the same post type
                        $args = array(
                            'post_type'      => get_post_type(), // Get current post type
                            'posts_per_page' => 1, // Limit to one post
                            'orderby'        => 'date',
                            'order'          => 'ASC', // First post in chronological order
                            'post_status'    => 'publish',
                        );
                        $first_post_query = new WP_Query($args);
                        if ($first_post_query->have_posts()) {
                            $first_post_query->the_post();
                            $next_post = get_post();
                        }
                        wp_reset_postdata(); // Reset query
                    }

                    if ($next_post) :
                        // Get the post data
                        $next_post_title = $next_post->post_title;
                        $next_post_url = get_permalink($next_post->ID);
                        $next_post_thumbnail = get_the_post_thumbnail_url($next_post->ID, 'full'); // Assuming featured image
                        ?>
                        <!-- Project Navigation -->
                        <div id="project-nav" class="dark-content">
                            <div class="next-project-wrap">
                                <div class="next-project-image">
                                    <div class="next-project-image-bg" style="background-image:url(<?php echo esc_url($next_post_thumbnail); ?>)">
                                    </div>
                                </div>
                                <div class="next-project-title">
                                    <div class="inner">
                                        <div class="main-subtitle has-animation" data-delay="100">
                                            <div class="subtitle-info">Next Project</div>
                                            <div class="subtitle-name"><?php echo esc_html($project_disciplines); ?></div>
                                        </div>
                                        <a class="main-title has-animation next-ajax-link-project hide-ball" data-delay="150" data-type="page-transition" href="<?php echo esc_url($next_post_url); ?>">
                                            <?php
                                            // Display each letter of the title in a separate span
                                            $title_chars = str_split($next_post_title);
                                            foreach ($title_chars as $char) :
                                                echo '<span>' . esc_html($char) . '</span>';
                                            endforeach;
                                            ?>
                                        </a>
										<div class="bottomMenu">
											<div class="et_pb_row">
												<div class="et_pb_column ">
													<?php
													 // Display the primary menu
													 wp_nav_menu(array(
														 'menu'           => 'Primary Menu', // Menu name or ID
														 'container'      => 'div',
														 'container_class'=> 'menu-container',
														 'menu_class'     => 'customMenu',
														 'fallback_cb'    => false,
													 ));
													?>
												</div>
											</div>
										</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--/Project Navigation -->
                    <?php endif; ?>
                   
                                            
                            
                </div>
                <!--/Main Content --> 
            </div>
            <!--/Main --> 
            <footer class="hidden">
                            <div id="footer-container">
                <div id="backtotop">
                    <div class="parallax-wrap">
                        <div class="parallax-element"><i class="fa fa-angle-up"></i></div>
                    </div>
                </div>
                        <div class="btTop">Back to top</div>                                                                            
                </div>
            </footer>
        
    
        </div>
<!--/Content Scroll -->
    </div>
    </div><?php
}
else if($theme_template == "Wild Horse")
{?>
<div class="cd-index cd-main-content">

<!-- Page Content -->
<div id="page-content" class="dark-content wild-horse">
 <!-- Content Scroll -->
 <div id="content-scroll">
            
            
            <!-- Main -->
            <div id="main">
            
                <!-- Hero Section -->
                <div id="hero" class="has-image">
                    <div id="hero-styles" class="parallax-onscroll">
                        <div id="hero-caption">
                            <div class="inner">
                                 <!-- Project Disciplines -->
                                 <?php if ($project_disciplines): ?>
                                        <div class="hero-subtitle">
                                            <?php echo esc_html($project_disciplines); ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php
                                    // Dynamic title for the portfolio
                                    $title = get_the_title(); // Replace with your dynamic title source, e.g., from a database or variable

                                    // Split the title into individual characters
                                    $title_chars = str_split($title);
 									$cut_title='';
									foreach ($title_chars as $char) {
 											$cut_title.=$char;
                                    }
 									$cleaned_title = str_replace("&#8217;", "'", $cut_title);
 									$final_title_chars = str_split($cleaned_title);
                                    // Generate the HTML with each character wrapped in a <span>
                                    echo '<div class="hero-title">';
                                    foreach ($final_title_chars as $char1) {
 											echo '<span>' . htmlspecialchars($char1) . '</span>';                                        
                                    }
                                    echo '</div>';
                                    ?>                   
                            </div>
                        </div> 
                    </div>
                    <a href="#main-content" class="next-slide"></a> 
                </div>
                <div id="hero-bg-wrapper">
                    <div id="hero-image-parallax">
                        <?php if ($hero_image && $video_hero === 'N'){
                                ?>
                                <div id="hero-bg-image" style="background-image:url(<?php echo esc_url($hero_image['url']); ?>)"></div>
                            <?php 
                            
                            }else if ($video_hero === 'Yes' && $hero_video_url){?>
                                <div id="hero-bg-image" style="background-image:url(<?php echo esc_url($hero_image['url']); ?>)">
									<div class="hero-video-wrapper">
                                        <video loop muted class="bgvid" preload="metadata">
                                            <source src="<?php echo esc_url($hero_video_url); ?>" type="video/mp4">
                                        </video>
                                    </div>
								</div>
                            <?php
                            }
                            else{ ?>
                                <div id="hero-bg-image" style="background-image:url(<?php echo esc_url($hero_image['url']); ?>)"></div>
                            <?php 
                            }?>
                    </div>
                </div>                         
                <!--/Hero Section -->   
                     
                
                <!-- Main Content -->
                <div id="main-content">
                    <div id="main-page-content">
                         <?php if ($header_text && $body_text){?>
                            <!-- Row -->
                            <div class="vc_row row_padding_top row_padding_bottom text-align-center sortData">
                                    
                                    <div class="has-animation">
                                        <?php if ($header_text): ?>
                                            <h1 class="has-mask mb-30"><?php echo esc_html($header_text); ?></h1>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="last">
                                        <?php /*<p class="has-animation" data-delay="100">Freedom’s Way National Heritage Area partnered with D&CO to develop the strategy and design for a refreshed brand, new website, wayfinding kiosks, and a microsite in celebration of the 250th anniversary of the American Revolution.</p>
                                    <p class="has-animation" data-delay="200">The goals of the project included raising awareness about the heritage area, clarifying the intent of the organization’s name, refreshing the brand and messaging, and designing an intuitive and interactive guide and online archive.
                                    </p>*/?>                            <!-- Body Text -->
                                    <?php /*if ($body_text): ?>
                                        <p class="has-animation" data-delay="100"><?php echo esc_html($body_text); ?></p>
                                    <?php endif;*/
                                    if ($body_text) {
                                        $data_delay=100;
                                        // Split the text into paragraphs
                                        $paragraphs = explode("\n", esc_html($body_text)); // Splits text by newline character
                                    
                                        // Loop through each paragraph and output with a unique class
                                        foreach ($paragraphs as $index => $paragraph) {
                                            $paragraph = trim($paragraph); // Remove extra spaces or line breaks
                                            if (!empty($paragraph)) {
                                                // Create a unique class for each paragraph
                                                echo '<p class="has-animation" data-delay="'.$data_delay.'">' . esc_html($paragraph) . '</p>';
                                                $data_delay=$data_delay+100;
                                            }
                                        }
                                    }
                                    /*if ($boxy_text) {
                                        $data_delay = 100;
                                    
                                        // Ensure the $boxy_text is treated as HTML and escaped securely
                                        $boxy_text = wp_kses_post($boxy_text);
                                    echo '===>'.$boxy_text.'<===';
                                        // Split the WYSIWYG content into paragraphs based on HTML tags
                                        $paragraphs = explode('</p>', $boxy_text); // Split by closing </p> tags
                                    
                                        // Loop through each paragraph
                                        foreach ($paragraphs as $paragraph) {
                                            $paragraph = trim($paragraph); // Remove any leading or trailing spaces
                                            if (!empty($paragraph)) {
                                                // Add back the closing </p> tag if it was split
                                                if (strpos($paragraph, '<p') !== false) {
                                                    $paragraph .= '</p>';
                                                }
                                    
                                                // Output the paragraph with a unique class and data-delay
                                                echo '<p class="has-animation" data-delay="' . $data_delay . '">' . $paragraph . '</p>';
                                                $data_delay += 100; // Increment delay
                                            }
                                        }
                                    }*/ ?>

                                    </div>
                                
                            </div>
                            <!--/Row -->
                            <?php
                            }
                            else if($header_text){
                            ?>
                                <!-- Row -->
                                <div class="vc_row row_padding_top row_padding_bottom text-align-center sortData">
                                    <h1 class="has-mask mb-30"><?php echo esc_html($header_text); ?></h1>
                                </div>
                                <!--/Row -->
                            <?php
                            }
							 else if ($body_text) {?>
							<div class="vc_row row_padding_all sortData">
								 <div class="last"> <?php
								 $data_delay=100;
								 // Split the text into paragraphs
								 $paragraphs = explode("\n", esc_html($body_text)); // Splits text by newline character

								 // Loop through each paragraph and output with a unique class
								 foreach ($paragraphs as $index => $paragraph) {
									 $paragraph = trim($paragraph); // Remove extra spaces or line breaks
									 if (!empty($paragraph)) {
										 // Create a unique class for each paragraph
										 echo '<p class="has-animation" data-delay="'.$data_delay.'">' . esc_html($paragraph) . '</p>';
										 $data_delay=$data_delay+100;
									 }
								 }
									 ?></div></div><?php
							 }
 							else{?>
							<div class="vc_row height120"></div><?php 
							 }
							?>
                       
                        <!--/Row -->
                        <?php $paralax_display=0;?>
                        <!-- Parallax Section -->
                        <?php if ($parallax_section): ?>
                            <!-- Row --> 
                            <div class="vc_row  full">
                            <?php foreach ($parallax_section as $parallax_item): ?>
                                <?php if ($parallax_item['parallax_type'] === 'image' && $parallax_item['parallax_image']): ?>
                                            <figure class="has-animation has-parallax">
                                                <img src="<?php echo esc_url($parallax_item['parallax_image']['url']); ?>" alt="><?php echo esc_attr($parallax_item['parallax_image']['alt']); ?>">               
                                                <?php if($parallax_item['parallax_image']['caption']){?> <figcaption><?php echo esc_attr($parallax_item['parallax_image']['caption']); ?></figcaption> <?php }?>
                                            </figure>
                                        
                                        
                                    <?php elseif ($parallax_item['parallax_type'] === 'video' && $parallax_item['parallax_video_url']): ?>
                                            <figure class="has-animation has-parallax">
                                                <video controls autoplay muted loop preload="metadata">
                                                    <source src="<?php echo esc_url($parallax_item['parallax_video_url']); ?>" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>
                                            </figure>
                                                    
                                                <?php endif; ?>            
                                <?php
                                $paralax_display++;?>
                                    
                                    <?php endforeach; ?>
                            </div>
                            <!--/Row -->
                        <?php endif; ?>
                        
                        
                        


<?php if ($content_heading_title && $body_text){?>
                            <!-- Row -->
                            <div class="vc_row row_padding_top text-align-center sortData">
                                    
                                    <div class="has-animation">
                                        <?php if ($content_heading_title): ?>
                                            <h1 class="has-mask mb-30"><?php echo esc_html($content_heading_title); ?></h1>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="last">
                                        <?php /*<p class="has-animation" data-delay="100">Freedom’s Way National Heritage Area partnered with D&CO to develop the strategy and design for a refreshed brand, new website, wayfinding kiosks, and a microsite in celebration of the 250th anniversary of the American Revolution.</p>
                                    <p class="has-animation" data-delay="200">The goals of the project included raising awareness about the heritage area, clarifying the intent of the organization’s name, refreshing the brand and messaging, and designing an intuitive and interactive guide and online archive.
                                    </p>*/?>                            <!-- Body Text -->
                                    <?php /*if ($body_text): ?>
                                        <p class="has-animation" data-delay="100"><?php echo esc_html($body_text); ?></p>
                                    <?php endif;*/
                                    if ($content_body_text) {
                                        $data_delay=100;
                                        // Split the text into paragraphs
                                        $paragraphs = explode("\n", esc_html($content_body_text)); // Splits text by newline character
                                    
                                        // Loop through each paragraph and output with a unique class
                                        foreach ($paragraphs as $index => $paragraph) {
                                            $paragraph = trim($paragraph); // Remove extra spaces or line breaks
                                            if (!empty($paragraph)) {
                                                // Create a unique class for each paragraph
                                                echo '<p class="has-animation" data-delay="'.$data_delay.'">' . esc_html($paragraph) . '</p>';
                                                $data_delay=$data_delay+100;
                                            }
                                        }
                                    }
                                    /*if ($boxy_text) {
                                        $data_delay = 100;
                                    
                                        // Ensure the $boxy_text is treated as HTML and escaped securely
                                        $boxy_text = wp_kses_post($boxy_text);
                                    echo '===>'.$boxy_text.'<===';
                                        // Split the WYSIWYG content into paragraphs based on HTML tags
                                        $paragraphs = explode('</p>', $boxy_text); // Split by closing </p> tags
                                    
                                        // Loop through each paragraph
                                        foreach ($paragraphs as $paragraph) {
                                            $paragraph = trim($paragraph); // Remove any leading or trailing spaces
                                            if (!empty($paragraph)) {
                                                // Add back the closing </p> tag if it was split
                                                if (strpos($paragraph, '<p') !== false) {
                                                    $paragraph .= '</p>';
                                                }
                                    
                                                // Output the paragraph with a unique class and data-delay
                                                echo '<p class="has-animation" data-delay="' . $data_delay . '">' . $paragraph . '</p>';
                                                $data_delay += 100; // Increment delay
                                            }
                                        }
                                    }*/ ?>

                                    </div>
                                
                            </div>
                            <!--/Row -->
                            <?php
                            }
                            else if($content_heading_title){
                            ?>
                                <!-- Row -->
                                <div class="vc_row row_padding_top row_padding_bottom text-align-center sortData">
                                    <h1 class="has-mask mb-30"><?php echo esc_html($content_heading_title); ?></h1>
                                </div>
                                <!--/Row -->
                            <?php
                            }
							 else if ($content_body_text) {?>
							<div class="vc_row row_padding_all sortData">
								 <div class="last"> <?php
								 $data_delay=100;
								 // Split the text into paragraphs
								 $paragraphs = explode("\n", esc_html($content_body_text)); // Splits text by newline character

								 // Loop through each paragraph and output with a unique class
								 foreach ($paragraphs as $index => $paragraph) {
									 $paragraph = trim($paragraph); // Remove extra spaces or line breaks
									 if (!empty($paragraph)) {
										 // Create a unique class for each paragraph
										 echo '<p class="has-animation" data-delay="'.$data_delay.'">' . esc_html($paragraph) . '</p>';
										 $data_delay=$data_delay+100;
									 }
								 }
									 ?></div></div><?php
							 }
 							else{?>
							<div class="vc_row height120"></div><?php 
							 }
							?>

                        
                        <?php
                        if($content_big_image || $media_repeater){
                            ?>
                           
                                <?php
                                if($content_big_image){
                                    ?>
                                     <!-- Row --> 
                            <div class="vc_row row_padding_top row_padding_left row_padding_right full"><figure class="has-animation">
                                    <img src="<?php echo esc_url($content_big_image['url']); ?>" 
                                    alt="<?php echo esc_attr($content_big_image['alt']); ?>">
                                    </figure>
                                </div><?php
                                }?>
                                <?php /*if ($media_repeater):?>
                                    <?php
                           
                            
                                        if($is_media_slider == "Yes"){?>
                                        <!-- Row -->
                                        <div class="vc_row row_padding_top has-animation" data-delay="10">
                                            
                                            <div class="container">
                                                
                                                <div class="slider">
                                                <?php foreach ($media_repeater as $media_item):
                                                ?><div class="slide">
                                                <?php if ($media_item['media_type'] === 'image' && $media_item['image']): ?>
                                                                
                                                                <img class="slide"
                                                                    src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                                    alt="<?php echo esc_attr($media_item['image']['alt']); ?>">
                                                                
                                                            
                                                        <?php elseif ($media_item['media_type'] === 'video' && $media_item['video_url']): ?>
                                                                <video controls>
                                                                    <source src="<?php echo esc_url($media_item['video_url']); ?>" type="video/mp4">
                                                                    Your browser does not support the video tag.
                                                                </video>
                                                            
                                                        <?php endif; ?>
                                                        </div> 
                                                    <?php endforeach; ?>
                                                </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <!--/Row --><?php
                                        }
                                        else{?>
                                        <!-- Row --> 
                                        <div class="vc_row full row_padding_all"><?php
                                        $total_media_items = count($media_repeater); // Get the total number of items
                                        $current_media_index = 0; // Initialize index counter ?>
                                        <div class="media-gallery">
                                            <?php foreach ($media_repeater as $media_item):
                                                $current_media_index++; // Increment the counter
                                                $is_last = $current_media_index === $total_media_items; // Check if it's the last loop ?>
                                                <?php 
                                            // $is_slider = $media_item['is_slider'] === 'Yes';
                                                $enable_lightbox = $media_item['enable_lightbox'] === 'Yes'; 
                                                ?>

                                                
                                                    <!-- Standard Media Item -->
                                                    <div class="one_third <?php echo $is_last ? ' last' : ''; ?>">
                                                        <?php if ($media_item['media_type'] === 'image' && $media_item['image']): ?>
                                                            <figure class="has-animation">
                                                                <?php
                                                                if($enable_lightbox)
                                                                {
                                                                    ?> <a href="<?php echo esc_url($media_item['image']['url']); ?>" class="image-link"><?php
                                                                }?>
                                                                <img 
                                                                    src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                                    alt="<?php echo esc_attr($media_item['image']['alt']); ?>" 
                                                                    <?php echo $enable_lightbox ? 'data-lightbox="media-gallery"' : ''; ?>>
                                                                    <?php
                                                                if($enable_lightbox)
                                                                {
                                                                    ?></a><?php
                                                                }?>    
                                                                </figure>
                                                        <?php elseif ($media_item['media_type'] === 'video' && $media_item['video_url']): ?>
                                                            <figure class="has-animation">
                                                                <video controls>
                                                                    <source src="<?php echo esc_url($media_item['video_url']); ?>" type="video/mp4">
                                                                    Your browser does not support the video tag.
                                                                </video>
                                                            </figure>
                                                        <?php endif; ?>
                                                    </div>
                                            
                                            <?php endforeach; ?>
                                        </div>
                                        </div><?php
                                        }?>
                                    
                                    <?php endif; */?>
                                    <?php if ($media_repeater):
                                            if($is_media_slider == "Yes"){?>
                                                <!-- Row -->
                                                <div class="vc_row row_padding_top has-animation" data-delay="10">
                                                    
                                                    <div class="container">
                                                        
                                                        <div class="slider">
                                                        <?php foreach ($media_repeater as $media_item):
                                                        ?><div class="slide">
                                                        <?php if ($media_item['media_type'] === 'image' && $media_item['image']): ?>
                                                                        
                                                                        <img class="slide"
                                                                            src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                                            alt="<?php echo esc_attr($media_item['image']['alt']); ?>">
                                                                        
                                                                    
                                                                <?php elseif ($media_item['media_type'] === 'video' && $media_item['video_url']): ?>
                                                                        <video controls preload="metadata">
                                                                            <source src="<?php echo esc_url($media_item['video_url']); ?>" type="video/mp4">
                                                                            Your browser does not support the video tag.
                                                                        </video>
                                                                    
                                                                <?php endif; ?>
                                                                </div> 
                                                            <?php endforeach; ?>
                                                        </div>
                                                        
                                                    </div>
                                                    
                                                </div>
                                                <!--/Row --><?php
                                                }
                                                if($is_media_gallery == "Yes"){
                                                ?>
                                                <?php /*<div class="vc_row row_padding_top row_padding_left row_padding_right full">
                                
                                                    <figure class="has-animation" style="opacity: 1; transform: translate3d(0px, 0px, 0px);">
                                                        <img src="https://s2.designcostaging.com/clients/designandco/wp-content/uploads/2024/12/5.jpg" alt="Image Title">
                                                    </figure>
                                                    
                                                    <hr><hr>
                                                    
                                                    <div class="one_half">
                                                        <figure class="has-animation" style="opacity: 1; transform: translate3d(0px, 0px, 0px);">
                                                            <a href="https://s2.designcostaging.com/clients/designandco/wp-content/uploads/2024/12/3.jpg" class="image-link"><img src="https://s2.designcostaging.com/clients/designandco/wp-content/uploads/2024/12/3.jpg" alt="Image Title"></a> 
                                                        </figure>
                                                    </div>
                                                    
                                                    <div class="one_half last">
                                                        <figure class="has-animation" data-delay="100" style="opacity: 1; transform: translate3d(0px, 0px, 0px);">
                                                            <a href="https://s2.designcostaging.com/clients/designandco/wp-content/uploads/2024/12/GPD-1.jpg" class="image-link"><img src="https://s2.designcostaging.com/clients/designandco/wp-content/uploads/2024/12/GPD-1.jpg" alt="Image Title"></a>
                                                        </figure>
                                                    </div>
                                                
                                                </div>
*/?>
                                                    <!-- Row --> 
                                                    <div class="vc_row row_padding_top row_padding_left row_padding_right full">
                                                    <?php
                                                            $total_media_items = count($media_repeater); // Get the total number of items
                                                            $current_media_index = 0; // Initialize index counter
                                                            $row = 1; ?>
                                                            <?php foreach ($media_repeater as $media_item):
                                                                    $current_media_index++; // Increment the counter
                                                                    $is_last = $current_media_index === $total_media_items; // Check if it's the last loop ?>
                                                                    <?php 
                                                                    ?>
                                                                    <?php 
                                                                    $is_slider = $media_item['is_slider'] === 'Yes';
                                                                    $enable_lightbox = $media_item['enable_lightbox'] === 'Yes'; 
                                                                    if($row == 1){
                                                                        ?>                                
                                                                        <figure class="has-animation">
                                                                        <?php
                                                                            if($enable_lightbox)
                                                                            {
                                                                                ?> <a href="<?php echo esc_url($media_item['image']['url']); ?>" class="image-link"><?php
                                                                            }?>
                                                                            <img 
                                                                                src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                                                alt="<?php echo esc_attr($media_item['image']['alt']); ?>" 
                                                                                <?php echo $enable_lightbox ? 'data-lightbox="media-gallery"' : ''; ?>>
                                                                                <?php
                                                                            if($enable_lightbox)
                                                                            {
                                                                                ?></a><?php
                                                                            }?>    
                                                                        </figure><div class="gap-60"></div><?php
                                                                    }
                                                                    else if($is_last){
                                                                        ?>
                                                                        <div class="one_half last">
                                                                        <figure class="has-animation">
                                                                            <?php
                                                                            if($enable_lightbox)
                                                                            {
                                                                                ?> <a href="<?php echo esc_url($media_item['image']['url']); ?>" class="image-link"><?php
                                                                            }?>
                                                                            <img 
                                                                                src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                                                alt="<?php echo esc_attr($media_item['image']['alt']); ?>" 
                                                                                <?php echo $enable_lightbox ? 'data-lightbox="media-gallery"' : ''; ?>>
                                                                                <?php
                                                                            if($enable_lightbox)
                                                                            {
                                                                                ?></a><?php
                                                                            }?>   
                                                                        </figure>
                                                                        </div><?php
                                                                    }
                                                                    else if ($row % 2 == 0) {
                                                                        ?><div class="one_half">
                                                                        <figure class="has-animation">
                                                                        <?php
                                                                            if($enable_lightbox)
                                                                            {
                                                                                ?> <a href="<?php echo esc_url($media_item['image']['url']); ?>" class="image-link"><?php
                                                                            }?>
                                                                            <img 
                                                                                src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                                                alt="<?php echo esc_attr($media_item['image']['alt']); ?>" 
                                                                                <?php echo $enable_lightbox ? 'data-lightbox="media-gallery"' : ''; ?>>
                                                                                <?php
                                                                            if($enable_lightbox)
                                                                            {
                                                                                ?></a><?php
                                                                            }?>   
                                                                        </figure>
                                                                        </div><?php    
                                                                    
                                                                    }
                                                                    else if ($row % 2 != 0) {
                                                                        ?><div class="one_half last">
                                                                        <figure class="has-animation">
                                                                        <?php
                                                                            if($enable_lightbox)
                                                                            {
                                                                                ?> <a href="<?php echo esc_url($media_item['image']['url']); ?>" class="image-link"><?php
                                                                            }?>
                                                                            <img 
                                                                                src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                                                alt="<?php echo esc_attr($media_item['image']['alt']); ?>" 
                                                                                <?php echo $enable_lightbox ? 'data-lightbox="media-gallery"' : ''; ?>>
                                                                                <?php
                                                                            if($enable_lightbox)
                                                                            {
                                                                                ?></a><?php
                                                                            }?>   
                                                                        </figure>
                                                                        </div><?php    
                                                                        
                                                                    }
                                                                
                                                                    $row++;
                                                                    ?>
                                                    <?php endforeach; ?>   
                                                    
                                                    </div>
                                                    <!--/Row -->
                                                    <?php 
                                                }
                                    endif; ?>
                                 </div>
                            <!--/Row --><?php
                        }?>
                        
                    
                    
                    <!-- </div> -->
                    <!--/Main Page Content --> 
                    
                    <!-- Project Navigation --> 
                    <?php
                    // Get the next post in the current post type
                    $next_post = get_adjacent_post(false, '', true); // false ensures it's the same post type

                    if (!$next_post) {
                        // If no next post exists, fetch the first post of the same post type
                        $args = array(
                            'post_type'      => get_post_type(), // Get current post type
                            'posts_per_page' => 1, // Limit to one post
                            'orderby'        => 'date',
                            'order'          => 'ASC', // First post in chronological order
                            'post_status'    => 'publish',
                        );
                        $first_post_query = new WP_Query($args);
                        if ($first_post_query->have_posts()) {
                            $first_post_query->the_post();
                            $next_post = get_post();
                        }
                        wp_reset_postdata(); // Reset query
                    }

                    if ($next_post) :
                        // Get the post data
                        $next_post_title = $next_post->post_title;
                        $next_post_url = get_permalink($next_post->ID);
                        $next_post_thumbnail = get_the_post_thumbnail_url($next_post->ID, 'full'); // Assuming featured image
                        ?>
                        <!-- Project Navigation -->
                        <div id="project-nav" class="dark-content">
                            <div class="next-project-wrap">
                                <div class="next-project-image">
                                    <div class="next-project-image-bg" style="background-image:url(<?php echo esc_url($next_post_thumbnail); ?>)">
                                    </div>
                                </div>
                                <div class="next-project-title">
                                    <div class="inner">
                                        <div class="main-subtitle has-animation" data-delay="100">
                                            <div class="subtitle-info">Next Project</div>
                                            <div class="subtitle-name"><?php echo esc_html($project_disciplines); ?></div>
                                        </div>
                                        <a class="main-title has-animation next-ajax-link-project hide-ball" data-delay="150" data-type="page-transition" href="<?php echo esc_url($next_post_url); ?>">
                                            <?php
                                            // Display each letter of the title in a separate span
                                            $title_chars = str_split($next_post_title);
                                            foreach ($title_chars as $char) :
                                                echo '<span>' . esc_html($char) . '</span>';
                                            endforeach;
                                            ?>
                                        </a>
										<div class="bottomMenu">
											<div class="et_pb_row">
												<div class="et_pb_column ">
													<?php
													 // Display the primary menu
													 wp_nav_menu(array(
														 'menu'           => 'Primary Menu', // Menu name or ID
														 'container'      => 'div',
														 'container_class'=> 'menu-container',
														 'menu_class'     => 'customMenu',
														 'fallback_cb'    => false,
													 ));
													?>
												</div>
											</div>
										</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--/Project Navigation -->
                    <?php endif; ?>
                                            
                            
                </div>
                <!--/Main Content --> 
            </div>
            <!--/Main --> 
            
            <!-- Footer -->
            <footer class="hidden">
                <div id="footer-container">
                    <div id="backtotop">
                        <div class="parallax-wrap">
                            <div class="parallax-element"><i class="fa fa-angle-up"></i></div>
                        </div>
                    </div>
					<div class="btTop">Back to top</div>
                </div>
            </footer>
            <!--/Footer -->
        
    
        </div>
        <!--/Content Scroll -->
     </div></div><?php
}
else if($theme_template == "Info Bugs"){
    ?>
    <div class="cd-index cd-main-content">

<!-- Page Content -->
<div id="page-content" class="dark-content info-bugs">
    <!-- Content Scroll -->
    <div id="content-scroll">
    
    
        <!-- Main -->
        <div id="main">
        
            <!-- Hero Section -->
            <div id="hero" class="has-image">
                <div id="hero-styles" class="parallax-onscroll">
                    <div id="hero-caption">
                        <div class="inner">
                            <!-- Project Disciplines -->
                            <?php if ($project_disciplines): ?>
                                    <div class="hero-subtitle">
                                        <?php echo esc_html($project_disciplines); ?>
                                    </div>
                                <?php endif; ?>
                                <?php
                                    // Dynamic title for the portfolio
                                    $title = get_the_title(); // Replace with your dynamic title source, e.g., from a database or variable

                                    // Split the title into individual characters
                                    $title_chars = str_split($title);
 									$cut_title='';
									foreach ($title_chars as $char) {
 											$cut_title.=$char;
                                    }
 									$cleaned_title = str_replace("&#8217;", "'", $cut_title);
 									$final_title_chars = str_split($cleaned_title);
                                    // Generate the HTML with each character wrapped in a <span>
                                    echo '<div class="hero-title">';
                                    foreach ($final_title_chars as $char1) {
 											echo '<span>' . htmlspecialchars($char1) . '</span>';                                        
                                    }
                                    echo '</div>';
                                    ?>                                 
                        </div>
                    </div> 
                </div>
                <a href="#main-content" class="next-slide"></a> 
            </div>
            <div id="hero-bg-wrapper">
                <div id="hero-image-parallax">
                <?php if ($hero_image && $video_hero === 'No'){
                        ?>
                        <div id="hero-bg-image" style="background-image:url(<?php echo esc_url($hero_image['url']); ?>)"></div>
                    <?php 
                    
                    }else if ($video_hero === 'Yes' && $hero_video_url){?>
					<div id="hero-bg-image" style="background-image:url(<?php echo esc_url($hero_image['url']); ?>)">
						<div class="hero-video-wrapper">
							<video loop muted class="bgvid" preload="metadata">
								<source src="<?php echo esc_url($hero_video_url); ?>" type="video/mp4">
							</video>
						</div>
					</div>
                    <?php
                    }
                    else{ ?>
                        <div id="hero-bg-image" style="background-image:url(<?php echo esc_url($hero_image['url']); ?>)"></div>
                    <?php 
                    
                    }?>
                </div>
            </div>                         
            <!--/Hero Section -->   
                 
            
            <!-- Main Content -->
            <div id="main-content">
                <div id="main-page-content" class="project-page">
                <?php if ($header_text){?> 
                        <!-- Row -->
                        <div class="vc_row row_padding_top text-align-center small sortData">
                            <h2 class="has-mask"><?php echo esc_html($header_text); ?></h2>
                        </div>
                        <!--/Row -->
                        <?php
                    }?>
                    <?php $paralax_display=0;?>
                        <!-- Parallax Section -->
                        <?php if ($parallax_section): ?>
                            <div class="vc_row full row_padding_top row_padding_bottom">
                                <?php foreach ($parallax_section as $parallax_item): ?>
                                    <?php
                                    if($paralax_display == 0)
                                        {?>
                                                <?php if ($parallax_item['parallax_type'] === 'image' && $parallax_item['parallax_image']): ?>
                                                        <figure class="has-animation has-parallax">
                                                            <img src="<?php echo esc_url($parallax_item['parallax_image']['url']); ?>" alt="<?php echo esc_attr($parallax_item['parallax_image']['alt']); ?>">               
                                                            <?php if($parallax_item['parallax_image']['caption']){?> <figcaption><?php echo esc_attr($parallax_item['parallax_image']['caption']); ?></figcaption> <?php }?>
                                                        </figure>
                                                    
                                                   
                                                    
                                                <?php elseif ($parallax_item['parallax_type'] === 'video' && $parallax_item['parallax_video_url']): ?>
                                                        <figure class="has-animation has-parallax">
                                                            <video controls autoplay muted loop preload="metadata">
                                                                <source src="<?php echo esc_url($parallax_item['parallax_video_url']); ?>" type="video/mp4">
                                                                Your browser does not support the video tag.
                                                            </video>
                                                        </figure>
                                                    
                                                <?php endif; ?>
                                           
                                        <?php
                                        
                                        }
                                        else{
                                            break;
                                        }
                                    
                                    $paralax_display++;?>
                                
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                   
                    
                    <?php
                    if($content_heading_title || $content_body_text){
                        ?> <!-- Row -->
                        <div class="vc_row small sortData">
                            
                            
                                <?php if($content_heading_title){?><div class="one_half"><h2 class="has-mask"><?php echo esc_html($content_heading_title);?></h2></div><?php }?>
                            
                            
                            <div <?php if($content_heading_title){?>
								 class="one_half last"
								 <?php } else{
								?>
								 class="text-align-center"
								 <?php 
						}?> >
                            <?php
                                    if ($content_body_text) {
                                        $data_delay=100;
                                        // Split the text into paragraphs
                                        $paragraphs = explode("\n", $content_body_text); // Splits text by newline character
                                    
                                        // Loop through each paragraph and output with a unique class
                                        foreach ($paragraphs as $index => $paragraph) {
                                            $paragraph = trim($paragraph); // Remove extra spaces or line breaks
                                            if (!empty($paragraph)) {
                                                // Create a unique class for each paragraph
                                                echo '<p class="has-animation" data-delay="'.$data_delay.'">'.esc_html($paragraph).'</p>';
                                                $data_delay=$data_delay+100;
                                            }
                                        }
                                    }?>
                                
                            </div>
                                                                                                
                        </div>
                        <!--/Row -->
                        <?php
                    }
                   
                    ?>
                     <?php if ($media_repeater):
                        if($is_media_slider == "Yes"){?>
                            <!-- Row -->
                            <div class="vc_row row_padding_top has-animation" data-delay="10">
                                
                                <div class="container">
                                    
                                    <div class="slider">
                                    <?php foreach ($media_repeater as $media_item):
                                    ?><div class="slide">
                                    <?php if ($media_item['media_type'] === 'image' && $media_item['image']): ?>
                                                    
                                                    <img class="slide"
                                                        src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                        alt="<?php echo esc_attr($media_item['image']['alt']); ?>">
                                                    
                                                
                                            <?php elseif ($media_item['media_type'] === 'video' && $media_item['video_url']): ?>
                                                    <video controls preload="metadata">
                                                        <source src="<?php echo esc_url($media_item['video_url']); ?>" type="video/mp4">
                                                        Your browser does not support the video tag.
                                                    </video>
                                                
                                            <?php endif; ?>
                                            </div> 
                                        <?php endforeach; ?>
                                    </div>
                                    
                                </div>
                                
                            </div>
                            <!--/Row -->
                            <?php
                            }
                            if($is_media_gallery == "Yes"){
                            /*?>
                                <!-- Row --> 
                                <div class="vc_row row_padding_top">
                                <?php
                                        $total_media_items = count($media_repeater); // Get the total number of items
                                        $current_media_index = 0; // Initialize index counter
                                        $row = 1; ?>
                                        <?php foreach ($media_repeater as $media_item):
                                                $current_media_index++; // Increment the counter
                                                $is_last = $current_media_index === $total_media_items; // Check if it's the last loop ?>
                                                <?php 
                                                ?>
                                                <?php 
                                                $is_slider = $media_item['is_slider'] === 'Yes';
                                                $enable_lightbox = $media_item['enable_lightbox'] === 'Yes'; 
                                                if($row == 1){
                                                    ?>                                
                                                    <figure class="has-animation">
                                                    <?php
                                                        if($enable_lightbox)
                                                        {
                                                            ?> <a href="<?php echo esc_url($media_item['image']['url']); ?>" class="image-link"><?php
                                                        }?>
                                                        <img 
                                                            src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                            alt="<?php echo esc_attr($media_item['image']['alt']); ?>" 
                                                            <?php echo $enable_lightbox ? 'data-lightbox="media-gallery"' : ''; ?>>
                                                            <?php
                                                        if($enable_lightbox)
                                                        {
                                                            ?></a><?php
                                                        }?>    
                                                    </figure><?php
                                                }
                                                else if($is_last){
                                                    ?><figure class="has-animation">
                                                        <?php
                                                        if($enable_lightbox)
                                                        {
                                                            ?> <a href="<?php echo esc_url($media_item['image']['url']); ?>" class="image-link"><?php
                                                        }?>
                                                        <img 
                                                            src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                            alt="<?php echo esc_attr($media_item['image']['alt']); ?>" 
                                                            <?php echo $enable_lightbox ? 'data-lightbox="media-gallery"' : ''; ?>>
                                                            <?php
                                                        if($enable_lightbox)
                                                        {
                                                            ?></a><?php
                                                        }?>   
                                                    </figure><?php
                                                }
                                                else if ($row % 2 == 0) {
                                                    ?><div class="one_half">
                                                    <figure class="has-animation">
                                                    <?php
                                                        if($enable_lightbox)
                                                        {
                                                            ?> <a href="<?php echo esc_url($media_item['image']['url']); ?>" class="image-link"><?php
                                                        }?>
                                                        <img 
                                                            src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                            alt="<?php echo esc_attr($media_item['image']['alt']); ?>" 
                                                            <?php echo $enable_lightbox ? 'data-lightbox="media-gallery"' : ''; ?>>
                                                            <?php
                                                        if($enable_lightbox)
                                                        {
                                                            ?></a><?php
                                                        }?>   
                                                    </figure>
                                                    </div><?php    
                                                
                                                }
                                                else if ($row % 2 != 0) {
                                                    ?><div class="one_half last">
                                                    <figure class="has-animation">
                                                    <?php
                                                        if($enable_lightbox)
                                                        {
                                                            ?> <a href="<?php echo esc_url($media_item['image']['url']); ?>" class="image-link"><?php
                                                        }?>
                                                        <img 
                                                            src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                            alt="<?php echo esc_attr($media_item['image']['alt']); ?>" 
                                                            <?php echo $enable_lightbox ? 'data-lightbox="media-gallery"' : ''; ?>>
                                                            <?php
                                                        if($enable_lightbox)
                                                        {
                                                            ?></a><?php
                                                        }?>   
                                                    </figure>
                                                    </div><?php    
                                                    
                                                }
                                            
                                                $row++;
                                                ?>
                                <?php endforeach; ?>   
                                
                                </div>
                                <!--/Row -->
                                <?php */
                                ?>
								
                                <?php
                                        $total_media_items = count($media_repeater); // Get the total number of items
                                        $current_media_index = 0; // Initialize index counter
                                        $row = 1; ?>
                                        <?php foreach ($media_repeater as $media_item):
                                                $current_media_index++; // Increment the counter
                                                $is_last = $current_media_index === $total_media_items; // Check if it's the last loop ?>
                                                <?php 
                                                ?>
                                                <?php 
                                                $is_slider = $media_item['is_slider'] === 'Yes';
                                                $enable_lightbox = $media_item['enable_lightbox'] === 'Yes'; 
												if($row == 2){?>
													<div class="vc_row row_padding_top row_padding_left row_padding_right full"><?php
												}
                                                if($row == 1){
                                                    ?> 
											<div class="vc_row row_padding_top full">
												<figure class="has-animation">
													<?php
																			if($enable_lightbox)
																			{
													?> <a href="<?php echo esc_url($media_item['image']['url']); ?>" class="image-link"><?php
																			}?>
													<img 
														 src="<?php echo esc_url($media_item['image']['url']); ?>" 
														 alt="<?php echo esc_attr($media_item['image']['alt']); ?>" 
														 <?php echo $enable_lightbox ? 'data-lightbox="media-gallery"' : ''; ?>>
													<?php
																			if($enable_lightbox)
																			{
													?></a><?php
																			}?>    
												</figure>
											</div>
                                                    
					
					<?php
                                                }
                                                else if($is_last){
                                                    ?>
                                                    <div class="one_half last">
                                                    <figure class="has-animation">
                                                        <?php
                                                        if($enable_lightbox)
                                                        {
                                                            ?> <a href="<?php echo esc_url($media_item['image']['url']); ?>" class="image-link"><?php
                                                        }?>
                                                        <img 
                                                            src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                            alt="<?php echo esc_attr($media_item['image']['alt']); ?>" 
                                                            <?php echo $enable_lightbox ? 'data-lightbox="media-gallery"' : ''; ?>>
                                                            <?php
                                                        if($enable_lightbox)
                                                        {
                                                            ?></a><?php
                                                        }?>   
                                                    </figure>
                                                    </div>
													<?php
                                                }
                                                else if ($row % 2 == 0) {
                                                    ?><div class="one_half">
                                                    <figure class="has-animation">
                                                    <?php
                                                        if($enable_lightbox)
                                                        {
                                                            ?> <a href="<?php echo esc_url($media_item['image']['url']); ?>" class="image-link"><?php
                                                        }?>
                                                        <img 
                                                            src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                            alt="<?php echo esc_attr($media_item['image']['alt']); ?>" 
                                                            <?php echo $enable_lightbox ? 'data-lightbox="media-gallery"' : ''; ?>>
                                                            <?php
                                                        if($enable_lightbox)
                                                        {
                                                            ?></a><?php
                                                        }?>   
                                                    </figure>
                                                    </div><?php    
                                                
                                                }
                                                else if ($row % 2 != 0) {
                                                    ?><div class="one_half last">
                                                    <figure class="has-animation">
                                                    <?php
                                                        if($enable_lightbox)
                                                        {
                                                            ?> <a href="<?php echo esc_url($media_item['image']['url']); ?>" class="image-link"><?php
                                                        }?>
                                                        <img 
                                                            src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                            alt="<?php echo esc_attr($media_item['image']['alt']); ?>" 
                                                            <?php echo $enable_lightbox ? 'data-lightbox="media-gallery"' : ''; ?>>
                                                            <?php
                                                        if($enable_lightbox)
                                                        {
                                                            ?></a><?php
                                                        }?>   
                                                    </figure>
                                                    </div><?php    
                                                    
                                                }
                                            
                                                $row++;
                                                ?>
                                <?php endforeach; ?>   
                                
                                </div><?php
                            }
                endif; ?>
                
                </div>
                <!--/Main Page Content --> 
                
                <!-- Project Navigation --> 
                <?php
                // Get the next post in the current post type
                $next_post = get_adjacent_post(false, '', true); // false ensures it's the same post type

                if (!$next_post) {
                    // If no next post exists, fetch the first post of the same post type
                    $args = array(
                        'post_type'      => get_post_type(), // Get current post type
                        'posts_per_page' => 1, // Limit to one post
                        'orderby'        => 'date',
                        'order'          => 'ASC', // First post in chronological order
                        'post_status'    => 'publish',
                    );
                    $first_post_query = new WP_Query($args);
                    if ($first_post_query->have_posts()) {
                        $first_post_query->the_post();
                        $next_post = get_post();
                    }
                    wp_reset_postdata(); // Reset query
                }

                if ($next_post) :
                    // Get the post data
                    $next_post_title = $next_post->post_title;
                    $next_post_url = get_permalink($next_post->ID);
                    $next_post_thumbnail = get_the_post_thumbnail_url($next_post->ID, 'full'); // Assuming featured image
                    ?>
                    <!-- Project Navigation -->
                    <div id="project-nav" class="dark-content">
                        <div class="next-project-wrap">
                            <div class="next-project-image">
                                <div class="next-project-image-bg" style="background-image:url(<?php echo esc_url($next_post_thumbnail); ?>)">
                                </div>
                            </div>
                            <div class="next-project-title">
                                <div class="inner">
                                    <div class="main-subtitle has-animation" data-delay="100">
                                        <div class="subtitle-info">Next Project</div>
                                        <div class="subtitle-name"><?php echo esc_html($project_disciplines); ?></div>
                                    </div>
                                    <a class="main-title has-animation next-ajax-link-project hide-ball" data-delay="150" data-type="page-transition" href="<?php echo esc_url($next_post_url); ?>">
                                        <?php
                                        // Display each letter of the title in a separate span
                                        $title_chars = str_split($next_post_title);
                                        foreach ($title_chars as $char) :
                                            echo '<span>' . esc_html($char) . '</span>';
                                        endforeach;
                                        ?>
                                    </a>
									<div class="bottomMenu">
										<div class="et_pb_row">
											<div class="et_pb_column ">
												<?php
												 // Display the primary menu
												 wp_nav_menu(array(
													 'menu'           => 'Primary Menu', // Menu name or ID
													 'container'      => 'div',
													 'container_class'=> 'menu-container',
													 'menu_class'     => 'customMenu',
													 'fallback_cb'    => false,
												 ));
												?>
											</div>
										</div>
									</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--/Project Navigation -->
                <?php endif; ?>
                                        
                        
            </div>
            <!--/Main Content --> 
        </div>
        <!--/Main --> 
        
        
        <!-- Footer -->
        <footer class="hidden">
            <div id="footer-container">
                <div id="backtotop">
                    <div class="parallax-wrap">
                        <div class="parallax-element"><i class="fa fa-angle-up"></i></div>
                    </div>
                </div>
				<div class="btTop">Back to top</div>
            </div>
        </footer>
        <!--/Footer -->
    

    </div>
    <!--/Content Scroll -->
    </div></div><?php
}
else if($theme_template == "Lady In Red"){
    ?>
    <div class="cd-index cd-main-content">

<!-- Page Content -->
<div id="page-content" class="dark-content lady-in-red">
    <!-- Content Scroll -->
    <div id="content-scroll">
            
            
            <!-- Main -->
            <div id="main">
            
                <!-- Hero Section -->
                <div id="hero" class="has-image">
                    <div id="hero-styles" class="parallax-onscroll">
                        <div id="hero-caption">
                            <div class="inner">
                                <!-- Project Disciplines -->
                                <?php if ($project_disciplines): ?>
                                        <div class="hero-subtitle">
                                            <?php echo esc_html($project_disciplines); ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php
                                    // Dynamic title for the portfolio
                                    $title = get_the_title(); // Replace with your dynamic title source, e.g., from a database or variable

                                    // Split the title into individual characters
                                    $title_chars = str_split($title);
 									$cut_title='';
									foreach ($title_chars as $char) {
 											$cut_title.=$char;
                                    }
 									$cleaned_title = str_replace("&#8217;", "'", $cut_title);
 									$final_title_chars = str_split($cleaned_title);
                                    // Generate the HTML with each character wrapped in a <span>
                                    echo '<div class="hero-title">';
                                    foreach ($final_title_chars as $char1) {
 											echo '<span>' . htmlspecialchars($char1) . '</span>';                                        
                                    }
                                    echo '</div>';
                                    ?>                                     
                            </div>
                        </div>  
                    </div>
                    <a href="#main-content" class="next-slide"></a> 
                </div>
                <div id="hero-bg-wrapper">
                    <div id="hero-image-parallax">
                    <?php if ($hero_image && $video_hero === 'No'){
                                ?>
                                <div id="hero-bg-image" style="background-image:url(<?php echo esc_url($hero_image['url']); ?>)"></div>
                            <?php 
                            
                            }else if ($video_hero === 'Yes' && $hero_video_url){?>
								<div id="hero-bg-image" class="light-content" style="background-image:url(<?php echo esc_url($hero_image['url']); ?>)">
                                	<div class="hero-video-wrapper">
                                        <video loop muted class="bgvid" preload="metadata">
                                            <source src="<?php echo esc_url($hero_video_url); ?>" type="video/mp4">
                                        </video>
                                    </div>
								</div>
                            <?php
                            }
                            else{?>
                                <div id="hero-bg-image" style="background-image:url(<?php echo esc_url($hero_image['url']); ?>)"></div>
                            <?php 
                            }?>
                    </div>
                </div>                         
                <!--/Hero Section -->   
                     
                
                <!-- Main Content -->
                <div id="main-content">
                    <div id="main-page-content">
                    <?php if ($header_text): ?>
                        <!-- Row -->
                        <div class="vc_row row_padding_top text-align-center small sortData">
                           <h2 class="has-mask"><?php echo esc_html($header_text); ?></h2>
                        </div>
                        <!--/Row -->
                        <?php endif; ?>
                        <?php $paralax_display=0;?>
                        <!-- Parallax Section -->
                        <?php if ($parallax_section): ?>
                            <div class="vc_row row_padding_top row_padding_bottom">
                                <?php foreach ($parallax_section as $parallax_item): ?>
                                    <?php
                                    if($paralax_display == 0)
                                        {?>
                                                <?php if ($parallax_item['parallax_type'] === 'image' && $parallax_item['parallax_image']): ?>
                                                        <figure class="has-animation has-parallax">
                                                            <img src="<?php echo esc_url($parallax_item['parallax_image']['url']); ?>" alt="<?php echo esc_attr($parallax_item['parallax_image']['alt']); ?>">               
                                                            <?php if($parallax_item['parallax_image']['caption']){?> <figcaption><?php echo esc_attr($parallax_item['parallax_image']['caption']); ?></figcaption> <?php }?>
                                                        </figure>
                                                    
                                                <?php elseif ($parallax_item['parallax_type'] === 'video' && $parallax_item['parallax_video_url']): ?>
                                                        <figure class="has-animation has-parallax">
                                                            <video controls autoplay muted loop preload="metadata">
                                                                <source src="<?php echo esc_url($parallax_item['parallax_video_url']); ?>" type="video/mp4">
                                                                Your browser does not support the video tag.
                                                            </video>
                                                        </figure>
                                                    
                                                <?php endif; ?>
                                        <?php
                                        }
                                        else{
                                            break;
                                        }
                                   
                                    $paralax_display++;?>
                                
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <!-- Row --> 
                       
                        <?php if ($content_heading_title): ?>
                             <!-- Row -->
                        <div class="vc_row small text-align-center sortData">
                            
                            <h1 class="has-mask"><?php echo esc_html($content_heading_title); ?></h1>                                
                                                                                                
                        </div>
                        <!--/Row -->
                            <?php endif; ?>
                       
                            <?php if ($parallax_section && count($parallax_section) > 1):
                            $paralax_display=0; ?>
                                <?php foreach ($parallax_section as $parallax_item): ?>
                                    <?php
                                    if($paralax_display == 1)
                                    {?>
                                            <?php if ($parallax_item['parallax_type'] === 'image' && $parallax_item['parallax_image']): ?>
                                                 <!-- Row --> 
                                                <div class="vc_row row_padding_top">
                                                    
                                                    <figure class="has-animation has-parallax">
                                                    <img src="<?php echo esc_url($parallax_item['parallax_image']['url']); ?>" alt="<?php echo esc_attr($parallax_item['parallax_image']['alt']); ?>">               
                                                    <?php if($parallax_item['parallax_image']['caption']){?> <figcaption><?php echo esc_attr($parallax_item['parallax_image']['caption']); ?></figcaption> <?php }?>
                                                    </figure>
                                                
                                                </div>
                                                <!--/Row -->
                                                
                                                
                                            <?php elseif ($parallax_item['parallax_type'] === 'video' && $parallax_item['parallax_video_url']): ?>
                                                <div class="vc_row row_padding_top">
                                                    <figure class="has-animation has-parallax">
                                                        <video controls autoplay muted loop preload="metadata">
                                                            <source src="<?php echo esc_url($parallax_item['parallax_video_url']); ?>" type="video/mp4">
                                                            Your browser does not support the video tag.
                                                        </video>
                                                    </figure>
                                                </div>
                                            <?php endif; ?>
                                        
                                    <?php
                                    
                                    }
                                    else if($paralax_display > 1){
                                        break;
                                    }
                                    $paralax_display++;?>
                                
                                <?php endforeach; ?>
                           
                        <?php endif; ?>
                         <!-- Center Header Text -->
                            <?php if ($center_header_text && $center_body_text){?>
                            <!-- Row -->
                            <div class="vc_row  row_padding_left row_padding_right sortData">
                                    
                                    <div class="has-animation">
                                        <?php if ($center_header_text): ?>
                                            <h2 class="has-mask mb-30"><?php echo esc_html($center_header_text); ?></h2>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="last">
                                        <?php /*<p class="has-animation" data-delay="100">Freedom’s Way National Heritage Area partnered with D&CO to develop the strategy and design for a refreshed brand, new website, wayfinding kiosks, and a microsite in celebration of the 250th anniversary of the American Revolution.</p>
                                    <p class="has-animation" data-delay="200">The goals of the project included raising awareness about the heritage area, clarifying the intent of the organization’s name, refreshing the brand and messaging, and designing an intuitive and interactive guide and online archive.
                                    </p>*/?>                            <!-- Body Text -->
                                    <?php /*if ($body_text): ?>
                                        <p class="has-animation" data-delay="100"><?php echo esc_html($body_text); ?></p>
                                    <?php endif;*/
                                    if ($center_body_text) {
                                        $data_delay=100;
                                        // Split the text into paragraphs
                                        $paragraphs = explode("\n", esc_html($center_body_text)); // Splits text by newline character
                                    
                                        // Loop through each paragraph and output with a unique class
                                        foreach ($paragraphs as $index => $paragraph) {
                                            $paragraph = trim($paragraph); // Remove extra spaces or line breaks
                                            if (!empty($paragraph)) {
                                                // Create a unique class for each paragraph
                                                echo '<p class="has-animation" data-delay="'.$data_delay.'">' . esc_html($paragraph) . '</p>';
                                                $data_delay=$data_delay+100;
                                            }
                                        }
                                    }
                                    /*if ($boxy_text) {
                                        $data_delay = 100;
                                    
                                        // Ensure the $boxy_text is treated as HTML and escaped securely
                                        $boxy_text = wp_kses_post($boxy_text);
                                    echo '===>'.$boxy_text.'<===';
                                        // Split the WYSIWYG content into paragraphs based on HTML tags
                                        $paragraphs = explode('</p>', $boxy_text); // Split by closing </p> tags
                                    
                                        // Loop through each paragraph
                                        foreach ($paragraphs as $paragraph) {
                                            $paragraph = trim($paragraph); // Remove any leading or trailing spaces
                                            if (!empty($paragraph)) {
                                                // Add back the closing </p> tag if it was split
                                                if (strpos($paragraph, '<p') !== false) {
                                                    $paragraph .= '</p>';
                                                }
                                    
                                                // Output the paragraph with a unique class and data-delay
                                                echo '<p class="has-animation" data-delay="' . $data_delay . '">' . $paragraph . '</p>';
                                                $data_delay += 100; // Increment delay
                                            }
                                        }
                                    }*/ ?>

                                    </div>
                                
                            </div>
                            <!--/Row -->
                            <?php
                            }
                            else if($center_header_text){
                            ?>
                                <!-- Row -->
                                <div class="vc_row  row_padding_bottom text-align-center small sortData">
                                    <h2 class="has-mask"><?php echo esc_html($center_header_text); ?></h2>
                                </div>
                                <!--/Row -->
                            <?php
                            }
							 else if ($center_body_text) {?>
							<div class="vc_row row_padding_left row_padding_right sortData">
								 <div class="last"> <?php
								 $data_delay=100;
								 // Split the text into paragraphs
								 $paragraphs = explode("\n", esc_html($center_body_text)); // Splits text by newline character

								 // Loop through each paragraph and output with a unique class
								 foreach ($paragraphs as $index => $paragraph) {
									 $paragraph = trim($paragraph); // Remove extra spaces or line breaks
									 if (!empty($paragraph)) {
										 // Create a unique class for each paragraph
										 echo '<p class="has-animation" data-delay="'.$data_delay.'">' . esc_html($paragraph) . '</p>';
										 $data_delay=$data_delay+100;
									 }
								 }
									 ?></div></div><?php
							 }
 							else{?>
							<div class="vc_row height120"></div><?php 
							 }
							?>







                        <?php
                        if($content_big_image || $media_repeater){
                            ?>
                           
                                <?php
                                if($content_big_image){
                                    ?>
                                     <!-- Row --> 
                            <div class="vc_row row_padding_top row_padding_left row_padding_right full"><figure class="has-animation">
                                    <img src="<?php echo esc_url($content_big_image['url']); ?>" 
                                    alt="<?php echo esc_attr($content_big_image['alt']); ?>">
                                    </figure>
                                </div><?php
                                }?>
                                
                                    <?php if ($media_repeater):
                                            if($is_media_slider == "Yes"){?>
                                                <!-- Row -->
                                                <div class="vc_row row_padding_top has-animation" data-delay="10">
                                                    
                                                    <div class="container">
                                                        
                                                        <div class="slider">
                                                        <?php foreach ($media_repeater as $media_item):
                                                        ?><div class="slide">
                                                        <?php if ($media_item['media_type'] === 'image' && $media_item['image']): ?>
                                                                        
                                                                        <img class="slide"
                                                                            src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                                            alt="<?php echo esc_attr($media_item['image']['alt']); ?>">
                                                                        
                                                                    
                                                                <?php elseif ($media_item['media_type'] === 'video' && $media_item['video_url']): ?>
                                                                        <video controls preload="metadata">
                                                                            <source src="<?php echo esc_url($media_item['video_url']); ?>" type="video/mp4">
                                                                            Your browser does not support the video tag.
                                                                        </video>
                                                                    
                                                                <?php endif; ?>
                                                                </div> 
                                                            <?php endforeach; ?>
                                                        </div>
                                                        
                                                    </div>
                                                    
                                                </div>
                                                <!--/Row --><?php
                                                }
                                                if($is_media_gallery == "Yes"){
                                                ?>
                                                
                                                    <!-- Row --> 
                                                    <div class="vc_row row_padding_top  full">
                                                    <?php
                                                            $total_media_items = count($media_repeater); // Get the total number of items
                                                            $current_media_index = 0; // Initialize index counter
                                                            $row = 1; ?>
                                                            <?php foreach ($media_repeater as $media_item):
                                                                    $current_media_index++; // Increment the counter
                                                                    $is_last = $current_media_index === $total_media_items; // Check if it's the last loop ?>
                                                                    <?php 
                                                                    ?>
                                                                    <?php 
                                                                    $is_slider = $media_item['is_slider'] === 'Yes';
                                                                    $enable_lightbox = $media_item['enable_lightbox'] === 'Yes'; 
                                                                    if($row == 1 || $row == 4){
                                                                        ?>                                
                                                                        <figure class="has-animation">
                                                                            <?php if($enable_lightbox): ?>
                                                                                <a href="<?php echo esc_url($media_item['image']['url']); ?>" class="image-link">
                                                                            <?php endif; ?>

                                                                            <img 
                                                                                src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                                                alt="<?php echo esc_attr($media_item['image']['alt']); ?>" 
                                                                                <?php echo $enable_lightbox ? 'data-lightbox="media-gallery"' : ''; ?>>

                                                                            <?php if($enable_lightbox): ?></a><?php endif; ?>
                                                                        </figure>
                                                                        <div class="gap-60"></div>
                                                                        <div class="row_padding_left row_padding_right">
                                                                        <?php
                                                                    } 


                                                                    else if($is_last){
                                                                        ?>
                                                                        <div class="one_half last">
                                                                        <figure class="has-animation">
                                                                            <?php
                                                                            if($enable_lightbox)
                                                                            {
                                                                                ?> <a href="<?php echo esc_url($media_item['image']['url']); ?>" class="image-link"><?php
                                                                            }?>
                                                                            <img 
                                                                                src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                                                alt="<?php echo esc_attr($media_item['image']['alt']); ?>" 
                                                                                <?php echo $enable_lightbox ? 'data-lightbox="media-gallery"' : ''; ?>>
                                                                                <?php
                                                                            if($enable_lightbox)
                                                                            {
                                                                                ?></a><?php
                                                                            }?>   
                                                                        </figure>
                                                                        </div><?php
                                                                    }
                                                                    else if ($row % 2 == 0) {
                                                                        ?><div class="one_half">
                                                                        <figure class="has-animation">
                                                                        <?php
                                                                            if($enable_lightbox)
                                                                            {
                                                                                ?> <a href="<?php echo esc_url($media_item['image']['url']); ?>" class="image-link"><?php
                                                                            }?>
                                                                            <img 
                                                                                src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                                                alt="<?php echo esc_attr($media_item['image']['alt']); ?>" 
                                                                                <?php echo $enable_lightbox ? 'data-lightbox="media-gallery"' : ''; ?>>
                                                                                <?php
                                                                            if($enable_lightbox)
                                                                            {
                                                                                ?></a><?php
                                                                            }?>   
                                                                        </figure>
                                                                        </div><?php    
                                                                    
                                                                    }
                                                                    else if ($row % 2 != 0) {
                                                                        ?><div class="one_half last">
                                                                        <figure class="has-animation">
                                                                        <?php
                                                                            if($enable_lightbox)
                                                                            {
                                                                                ?> <a href="<?php echo esc_url($media_item['image']['url']); ?>" class="image-link"><?php
                                                                            }?>
                                                                            <img 
                                                                                src="<?php echo esc_url($media_item['image']['url']); ?>" 
                                                                                alt="<?php echo esc_attr($media_item['image']['alt']); ?>" 
                                                                                <?php echo $enable_lightbox ? 'data-lightbox="media-gallery"' : ''; ?>>
                                                                                <?php
                                                                            if($enable_lightbox)
                                                                            {
                                                                                ?></a><?php
                                                                            }?>   
                                                                        </figure>
                                                                        </div><?php    
                                                                        
                                                                    }
                                                                
                                                                    $row++;
                                                                    ?>
                                                    <?php endforeach; ?>   
                                                    
                                                    </div>
                                                    <!--/Row -->
                                                    <?php 
                                                }
                                    endif; ?>
                                 <?php /*</div>*/?>
                            <!--/Row --><?php
                        }?>
                    
                    <div class="vc_row full row_padding_bottom row_padding_left row_padding_right">
                                    
                                    <!-- Video Player -->
                                    <div class="video-wrapper has-animation">                   
                                        <?php 
$image = get_field('video_cover_image');
if( !empty( $image ) ): ?>
      <div class="video-cover" data-src="<?php echo esc_url($image['url']); ?>"></div>
<?php endif; ?>
                                      
                                        <video class="bgvid" controls loop preload="auto" >
                                            <source src="<?php echo esc_attr( get_field('bottom_video_url') ); ?>" type="video/mp4">
                                        </video>
                                        
                                        <div class="control">
                                            <div class="btmControl">                        
                                                <div class="progress-bar">
                                                    <div class="progress">
                                                        <span class="bufferBar"></span>
                                                        <span class="timeBar"></span>
                                                    </div>
                                                </div>
                                                <div class="video-btns">
                                                    <div class="sound sound2 btn" title="Mute/Unmute sound">
                                                        <i class="fa fa-volume-up" aria-hidden="true"></i>
                                                        <i class="fa fa-volume-off" aria-hidden="true"></i>
                                                    </div>
                                                    <div class="btnFS btn" title="Switch to full screen">
                                                        <i class="fa fa-expand" aria-hidden="true"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    
                                    </div>                    
                                    <!--/Video Player -->
                                    
                    </div>
              </div>
                <!--/Main Page Content --> 
                    
                    <!-- Project Navigation --> 
                    <?php
                    // Get the next post in the current post type
                    //$next_post = get_adjacent_post(false, '', false); // false ensures it's the same post type
                    $next_post = get_adjacent_post(false, '', true); // false ensures it's the same post type

                    if (!$next_post) {
                        // If no next post exists, fetch the first post of the same post type
                        $args = array(
                            'post_type'      => get_post_type(), // Get current post type
                            'posts_per_page' => 1, // Limit to one post
                            'orderby'        => 'date',
                            'order'          => 'ASC', // First post in chronological order
                            'post_status'    => 'publish',
                        );
                        $first_post_query = new WP_Query($args);
                        if ($first_post_query->have_posts()) {
                            $first_post_query->the_post();
                            $next_post = get_post();
                        }
                        wp_reset_postdata(); // Reset query
                    }

                    if ($next_post) :
                        // Get the post data
                        $next_post_title = $next_post->post_title;
                        $next_post_url = get_permalink($next_post->ID);
                        $next_post_thumbnail = get_the_post_thumbnail_url($next_post->ID, 'full'); // Assuming featured image
                        ?>
                        <!-- Project Navigation -->
                        <div id="project-nav" class="dark-content">
                            <div class="next-project-wrap">
                                <div class="next-project-image">
                                    <div class="next-project-image-bg" style="background-image:url(<?php echo esc_url($next_post_thumbnail); ?>)">
                                    </div>
                                </div>
                                <div class="next-project-title">
                                    <div class="inner">
                                        <div class="main-subtitle has-animation" data-delay="100">
                                            <div class="subtitle-info">Next Project</div>
                                            <div class="subtitle-name"><?php echo esc_html($project_disciplines); ?></div>
                                        </div>
                                        <a class="main-title has-animation next-ajax-link-project hide-ball" data-delay="150" data-type="page-transition" href="<?php echo esc_url($next_post_url); ?>">
                                            <?php
                                            // Display each letter of the title in a separate span
                                            $title_chars = str_split($next_post_title);
                                            foreach ($title_chars as $char) :
                                                echo '<span>' . esc_html($char) . '</span>';
                                            endforeach;
                                            ?>
                                        </a>
										<div class="bottomMenu">
											<div class="et_pb_row">
												<div class="et_pb_column ">
													<?php
													 // Display the primary menu
													 wp_nav_menu(array(
														 'menu'           => 'Primary Menu', // Menu name or ID
														 'container'      => 'div',
														 'container_class'=> 'menu-container',
														 'menu_class'     => 'customMenu',
														 'fallback_cb'    => false,
													 ));
													?>
												</div>
											</div>
										</div>
                                    </div>
                                </div>
								
                            </div>
							
                        </div>
                        <!--/Project Navigation -->
                    <?php endif; ?>
                                            
                            
                </div>
                <!--/Main Content --> 
            </div>
            <!--/Main -->                        
            <!-- Footer -->
            <footer class="hidden">
                            <div id="footer-container">
                                                                    <div id="backtotop">
                    <div class="parallax-wrap">
                        <div class="parallax-element"><i class="fa fa-angle-up"></i></div>
                    </div>
                </div>
                       <div class="btTop">Back to top</div>
                </div>
            </footer>
            <!--/Footer -->
        
    
        </div>
        <!--/Content Scroll -->
        </div></div>
        <?php
}
?>
</main>

    </div>
     <div class="cd-cover-layer"></div>
    <div id="magic-cursor" class="light-content">
        <div id="ball">
        	<div id="hold-event"></div>
        	<div id="ball-loader"></div>
        </div>
    </div>
    <div id="clone-image"></div>
    <div id="rotate-device"></div>
<?php /* Dynamic code end*/?>
<?php /*
<script>
    jQuery(document).ready(function ($) {
        // Select the scroll container and sections
        const $scrollContainer = $('#content-scroll .scroll-content');
        const $sections = $('#main-content'); // Use a class for multiple sections
        const totalSections = $sections.length;
        
        let currentSectionIndex = 0;

        // Scroll to the specified section
        function scrollToSection(index) {
            if (index < 0 || index > totalSections) return; // Ensure index is within bounds
            currentSectionIndex = index;
            const translateY = -index * 100; // Move by 100% per section
            //$scrollContainer.css('transform', `translate3d(0, ${translateY}%, 0)`);
            jQuery('#content-scroll .scroll-content').css('transform', `translate3d(0, ${translateY}%, 0)`);
            jQuery('#content-scroll .scroll-content').addClass('mcheck');
        }

        
        jQuery(".next-slide").click(function(e) {
            scrollToSection(currentSectionIndex + 1);
    	});
         
    });
</script>*/ /*?>
<script>
    jQuery(document).ready(function ($) {
        // Select the scroll container and sections
        const $scrollContainer = $('#content-scroll .scroll-content');
        const $sections = $('#main-content #main-page-content'); // Use class for multiple sections
        const totalSections = $sections.length;
        let currentSectionIndex = 0;

        // Set smooth scrolling with CSS
        $('#content-scroll .scroll-content').css({
            'transition': 'transform 0.8s ease-in-out',
            'will-change': 'transform'
        });

        // Recalculate section height dynamically
        function getSectionHeight() {
            return $(window).height(); // Use window height for full-screen sections
        }

        // Scroll to the specified section
        function scrollToSection(index) {
            // Ensure index is within bounds
           // if (index < 0 || index >= totalSections) return;
            index = 1;
            // Update the current section index
            currentSectionIndex = index;

            // Calculate the translateY value based on section index
            //const translateY = -index * getSectionHeight();
            const translateY = -index * getSectionHeight();

           

            // Optional: Show scrollbar or additional effects
            $('.scrollbar-track-y').addClass('show').css('display', 'block');
            
            
            
            for (let lp = 0; lp <= getSectionHeight(); lp++) {
                setTimeout(() => {
                    // Apply the transform to scroll container
                    $('#content-scroll .scroll-content').css('transform', `translate3d(0, -${lp}px, 0)`);
                }, lp); // Adds a slight delay for each step for smoother animation
            }

             
        }

        // Handle click event for the next slide button
        $('.next-slide').click(function (e) {
            e.preventDefault(); // Prevent default behavior
            scrollToSection(currentSectionIndex + 1);
        });

       

        // Recalculate section height and adjust scroll position on window resize
        $(window).resize(function () {
            // Adjust the scroll position for the current section
            const translateY = -currentSectionIndex * getSectionHeight();
            $('#content-scroll .scroll-content').css('transform', `translate3d(0, ${translateY}px, 0)`);
        });

        // Optional: Initialize to the first section on page load
       // scrollToSection(0);
    });
</script>


<?php
*//*?>
<script>
    jQuery(document).ready(function ($) {
        // Select the scroll container and sections
        const $scrollContainer = $('#content-scroll .scroll-content');
        const $sections = $('#main-content #main-page-content'); // Use class for multiple sections
        const $scrollbarThumb = $('.scrollbar-thumb-y'); // Scrollbar thumb element
        const totalSections = $sections.length;
        let currentSectionIndex = 0;

        // Set smooth scrolling with CSS
        $scrollContainer.css({
            'transition': 'transform 0.8s ease-in-out',
            'will-change': 'transform'
        });

        $scrollbarThumb.css({
            'transition': 'transform 0.8s ease-in-out',
            'will-change': 'transform'
        });

        // Recalculate section height dynamically
        function getSectionHeight() {
            return $(window).height(); // Use window height for full-screen sections
        }

        // Update scrollbar position
        
        function updateScrollbar() {
            const $scrollbarThumb = $('.scrollbar-thumb-y'); // Select the scrollbar thumb element
            const scrollbarHeight = $scrollbarThumb.parent().height();
            const thumbHeight = $scrollbarThumb.outerHeight();
            const maxTranslate = scrollbarHeight - thumbHeight;
            //alert(thumbHeight);
            // Always move the thumb to the maximum translation
            const translateY = thumbHeight;
        
            // Apply the translation to the scrollbar thumb
            $scrollbarThumb.css('transform', `translate3d(0, ${translateY}px, 0)`);
        }


        // Scroll to the specified section
        function scrollToSection(index) {
            // Ensure index is within bounds
            //if (index < 0 || index >= totalSections) return;
            index = 1;
            // Update the current section index
            currentSectionIndex = index;

            // Calculate the translateY value based on section index
            const translateY = -index * getSectionHeight();

            // Apply the transform to scroll container
            //$('#content-scroll .scroll-content').css('transform', `translate3d(0, ${translateY}px, 0)`);

            // Update scrollbar thumb position
            updateScrollbar(index);

            // Optional: Show scrollbar or additional effects
            $('.scrollbar-track-y').addClass('show').css('display', 'block');
            //const currentScroll = Math.abs(parseInt($('.scrollbar-thumb-y').css('transform').split(',')[5])) || 0;
            
            //const currentScroll = parseFloat($('.scrollbar-thumb-y').css('transform').split(',')[5]) || 0;
            //console.log('Current Scroll Position:', currentScroll);

            const transformValue = $('.scrollbar-thumb-y').css('transform');
            
           
// Get the style attribute directly
const element = document.querySelector('#content-scroll .scroll-content'); // Replace with your selector
const style = element.getAttribute('style'); // Get the inline style

let currentScroll = 0;

if (style) {
    // Match the translate3d values specifically from the style
    const match = style.match(/translate3d\([^,]+,\s*([^,]+),\s*[^)]+\)/);
    if (match) {
        currentScroll = parseFloat(match[1].trim()) || 0; // Extract the Y-value (42px)
    }
}
//alert(currentScroll);
currentScroll = Math.abs(parseFloat(currentScroll) || 0);
            for (let lp = currentScroll; lp <= getSectionHeight(); lp++) {
                setTimeout(() => {
                    // Apply the transform to scroll container
                    $('#content-scroll .scroll-content').css('transform', `translate3d(0, -${lp}px, 0)`);
                }, lp); // Adds a slight delay for each step for smoother animation
            }
        }

        // Handle click event for the next slide button
        $('.next-slide').click(function (e) {
            e.preventDefault(); // Prevent default behavior
            scrollToSection(currentSectionIndex + 1);
        });

        // Handle click event for the previous slide button
        $('.prev-slide').click(function (e) {
            e.preventDefault(); // Prevent default behavior
            scrollToSection(currentSectionIndex - 1);
        });

        // Recalculate section height and adjust scroll position on window resize
        $(window).resize(function () {
            // Adjust the scroll position for the current section
            const translateY = -currentSectionIndex * getSectionHeight();
            $('#content-scroll .scroll-content').css('transform', `translate3d(0, ${translateY}px, 0)`);

            // Update scrollbar thumb position
            updateScrollbar(currentSectionIndex);
        });

        // Optional: Initialize to the first section on page load
       // scrollToSection(0);
    });
</script>
<?php
*/

    ?>
				<?php
				



// Load footer.
get_footer();
?>