<?php
/**
 * Plugin Name: InstaWP Job Board
 * Description: A minimal job board plugin with custom post type and taxonomy
 * Version: 1.0.0
 * Author: InstaWP
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register job custom post type and taxonomy
 */
function instawp_register_job_post_type() {
    // Register Job Custom Post Type
    $job_labels = array(
        'name'               => 'Jobs',
        'singular_name'      => 'Job',
        'menu_name'          => 'Jobs',
        'name_admin_bar'     => 'Job',
        'add_new'            => 'Add New',
        'add_new_item'       => 'Add New Job',
        'new_item'           => 'New Job',
        'edit_item'          => 'Edit Job',
        'view_item'          => 'View Job',
        'all_items'          => 'All Jobs',
        'search_items'       => 'Search Jobs',
        'parent_item_colon'  => 'Parent Jobs:',
        'not_found'          => 'No jobs found.',
        'not_found_in_trash' => 'No jobs found in Trash.'
    );

    $job_args = array(
        'labels'             => $job_labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'job', 'with_front' => false ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 20,
        'menu_icon'          => 'dashicons-businesswoman',
        'supports'           => array( 'title', 'editor', 'thumbnail' ),
        'show_in_rest'       => true
    );

    register_post_type( 'job', $job_args );

    // Register Job Category Taxonomy
    $category_labels = array(
        'name'                       => 'Job Categories',
        'singular_name'              => 'Job Category',
        'search_items'               => 'Search Job Categories',
        'popular_items'              => 'Popular Job Categories',
        'all_items'                  => 'All Job Categories',
        'parent_item'                => 'Parent Job Category',
        'parent_item_colon'          => 'Parent Job Category:',
        'edit_item'                  => 'Edit Job Category',
        'update_item'                => 'Update Job Category',
        'add_new_item'               => 'Add New Job Category',
        'new_item_name'              => 'New Job Category Name',
        'separate_items_with_commas' => 'Separate job categories with commas',
        'add_or_remove_items'        => 'Add or remove job categories',
        'choose_from_most_used'      => 'Choose from the most used job categories',
        'not_found'                  => 'No job categories found.',
        'menu_name'                  => 'Job Categories',
    );

    $category_args = array(
        'hierarchical'      => true,
        'labels'            => $category_labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'job-category', 'with_front' => false ),
        'show_in_rest'      => true,
        'public'            => true,
    );

    register_taxonomy( 'job_category', array( 'job' ), $category_args );
}

add_action( 'init', 'instawp_register_job_post_type' );

/**
 * Sanitize company name field
 */
function instawp_sanitize_company( $value ) {
    return sanitize_text_field( $value );
}

/**
 * Sanitize location field
 */
function instawp_sanitize_location( $value ) {
    return sanitize_text_field( $value );
}

/**
 * Sanitize salary field
 */
function instawp_sanitize_salary( $value ) {
    return sanitize_text_field( $value );
}

/**
 * Sanitize job type field
 */
function instawp_sanitize_job_type( $value ) {
    $allowed_types = array( 'full-time', 'part-time', 'contract', 'temporary', 'internship', 'freelance' );
    return in_array( $value, $allowed_types, true ) ? $value : '';
}

/**
 * Sanitize apply URL field
 */
function instawp_sanitize_apply_url( $value ) {
    return esc_url_raw( $value );
}

/**
 * Sanitize logo ID field
 */
function instawp_sanitize_logo_id( $value ) {
    return absint( $value );
}

/**
 * Sanitize expiry date field
 */
function instawp_sanitize_expiry_date( $value ) {
    if ( empty( $value ) ) {
        return '';
    }
    
    // Validate Y-m-d format
    $date = DateTime::createFromFormat( 'Y-m-d', $value );
    if ( $date && $date->format( 'Y-m-d' ) === $value ) {
        return $value;
    }
    
    return '';
}

/**
 * Register job meta fields
 */
function instawp_register_job_meta() {
    // Company
    register_post_meta( 'job', 'company', array(
        'type'              => 'string',
        'description'       => 'Company name',
        'single'            => true,
        'show_in_rest'      => true,
        'sanitize_callback' => 'instawp_sanitize_company',
        'auth_callback'     => '__return_true',
    ) );

    // Location
    register_post_meta( 'job', 'location', array(
        'type'              => 'string',
        'description'       => 'Job location',
        'single'            => true,
        'show_in_rest'      => true,
        'sanitize_callback' => 'instawp_sanitize_location',
        'auth_callback'     => '__return_true',
    ) );

    // Salary
    register_post_meta( 'job', 'salary', array(
        'type'              => 'string',
        'description'       => 'Job salary',
        'single'            => true,
        'show_in_rest'      => true,
        'sanitize_callback' => 'instawp_sanitize_salary',
        'auth_callback'     => '__return_true',
    ) );

    // Job Type
    register_post_meta( 'job', 'job_type', array(
        'type'              => 'string',
        'description'       => 'Type of job',
        'single'            => true,
        'show_in_rest'      => true,
        'sanitize_callback' => 'instawp_sanitize_job_type',
        'auth_callback'     => '__return_true',
    ) );

    // Apply URL
    register_post_meta( 'job', 'apply_url', array(
        'type'              => 'string',
        'description'       => 'URL to apply for the job',
        'single'            => true,
        'show_in_rest'      => true,
        'sanitize_callback' => 'instawp_sanitize_apply_url',
        'auth_callback'     => '__return_true',
    ) );

    // Logo ID
    register_post_meta( 'job', 'logo_id', array(
        'type'              => 'integer',
        'description'       => 'Company logo media ID',
        'single'            => true,
        'show_in_rest'      => true,
        'sanitize_callback' => 'instawp_sanitize_logo_id',
        'auth_callback'     => '__return_true',
    ) );

    // Expiry Date
    register_post_meta( 'job', 'expiry_date', array(
        'type'              => 'string',
        'description'       => 'Job expiry date in Y-m-d format',
        'single'            => true,
        'show_in_rest'      => true,
        'sanitize_callback' => 'instawp_sanitize_expiry_date',
        'auth_callback'     => '__return_true',
    ) );
}

add_action( 'init', 'instawp_register_job_meta' );

/**
 * Handle job submission form processing
 */
function instawp_handle_job_submission() {
    // Check if form was submitted
    if ( ! isset( $_POST['submit_job'] ) || ! wp_verify_nonce( $_POST['job_submit_nonce'], 'job_submit_action' ) ) {
        return false;
    }

    $errors = array();
    $success = false;

    // Validate required fields
    $title = sanitize_text_field( $_POST['job_title'] ?? '' );
    $content = wp_kses_post( $_POST['job_description'] ?? '' );
    $company = sanitize_text_field( $_POST['company'] ?? '' );
    $location = sanitize_text_field( $_POST['location'] ?? '' );
    $job_type = sanitize_text_field( $_POST['job_type'] ?? '' );
    $salary = sanitize_text_field( $_POST['salary'] ?? '' );
    $apply_url = esc_url_raw( $_POST['apply_url'] ?? '' );
    $expiry_date = sanitize_text_field( $_POST['expiry_date'] ?? '' );
    $job_category = absint( $_POST['job_category'] ?? 0 );

    // Validation
    if ( empty( $title ) ) {
        $errors[] = 'Job title is required.';
    }
    if ( empty( $content ) ) {
        $errors[] = 'Job description is required.';
    }
    if ( empty( $company ) ) {
        $errors[] = 'Company name is required.';
    }
    if ( empty( $location ) ) {
        $errors[] = 'Location is required.';
    }
    if ( empty( $job_type ) ) {
        $errors[] = 'Job type is required.';
    }
    if ( ! empty( $apply_url ) && ! filter_var( $apply_url, FILTER_VALIDATE_URL ) ) {
        $errors[] = 'Please enter a valid URL.';
    }
    if ( ! empty( $expiry_date ) ) {
        $date = DateTime::createFromFormat( 'Y-m-d', $expiry_date );
        if ( ! $date || $date->format( 'Y-m-d' ) !== $expiry_date ) {
            $errors[] = 'Please enter a valid expiry date (YYYY-MM-DD).';
        }
    }

    // Handle file upload
    $logo_id = 0;
    if ( ! empty( $_FILES['logo']['name'] ) ) {
        require_once( ABSPATH . 'wp-admin/includes/image.php' );
        require_once( ABSPATH . 'wp-admin/includes/file.php' );
        require_once( ABSPATH . 'wp-admin/includes/media.php' );

        $uploadedfile = $_FILES['logo'];
        $upload_overrides = array( 'test_form' => false );

        // Validate file type
        $allowed_types = array( 'image/jpeg', 'image/png', 'image/gif' );
        if ( ! in_array( $uploadedfile['type'], $allowed_types ) ) {
            $errors[] = 'Please upload a valid image file (JPG, PNG, or GIF).';
        } else {
            $movefile = wp_handle_upload( $uploadedfile, $upload_overrides );
            
            if ( $movefile && ! isset( $movefile['error'] ) ) {
                $attachment = array(
                    'post_mime_type' => $uploadedfile['type'],
                    'post_title'     => preg_replace( '/\.[^.]+$/', '', basename( $uploadedfile['name'] ) ),
                    'post_content'   => '',
                    'post_status'    => 'inherit'
                );

                $logo_id = wp_insert_attachment( $attachment, $movefile['file'] );
                if ( $logo_id ) {
                    $attachment_data = wp_generate_attachment_metadata( $logo_id, $movefile['file'] );
                    wp_update_attachment_metadata( $logo_id, $attachment_data );
                }
            } else {
                $errors[] = 'Error uploading logo: ' . $movefile['error'];
            }
        }
    }

    // If no errors, create the job post
    if ( empty( $errors ) ) {
        $post_data = array(
            'post_title'   => $title,
            'post_content' => $content,
            'post_type'    => 'job',
            'post_status'  => 'pending',
            'post_author'  => get_current_user_id(),
        );

        $post_id = wp_insert_post( $post_data );

        if ( $post_id && ! is_wp_error( $post_id ) ) {
            // Save meta fields
            update_post_meta( $post_id, 'company', $company );
            update_post_meta( $post_id, 'location', $location );
            update_post_meta( $post_id, 'salary', $salary );
            update_post_meta( $post_id, 'job_type', $job_type );
            update_post_meta( $post_id, 'apply_url', $apply_url );
            update_post_meta( $post_id, 'expiry_date', $expiry_date );
            if ( $logo_id ) {
                update_post_meta( $post_id, 'logo_id', $logo_id );
            }

            // Set job category
            if ( $job_category ) {
                wp_set_post_terms( $post_id, array( $job_category ), 'job_category' );
            }

            $success = true;
        } else {
            $errors[] = 'Error creating job post. Please try again.';
        }
    }

    return array( 'success' => $success, 'errors' => $errors );
}

/**
 * Job submit shortcode
 */
function instawp_job_submit_shortcode( $atts ) {
    // Process form if submitted
    $result = instawp_handle_job_submission();

    ob_start();

    // Show success message
    if ( $result && $result['success'] ) {
        echo '<div class="job-submit-success"><p>Thanks, pending review.</p></div>';
        return ob_get_clean();
    }

    // Show errors
    if ( $result && ! empty( $result['errors'] ) ) {
        echo '<div class="job-submit-errors">';
        echo '<ul>';
        foreach ( $result['errors'] as $error ) {
            echo '<li>' . esc_html( $error ) . '</li>';
        }
        echo '</ul>';
        echo '</div>';
    }

    // Get job categories for dropdown
    $job_categories = get_terms( array(
        'taxonomy' => 'job_category',
        'hide_empty' => false,
    ) );

    // Job types
    $job_types = array(
        'full-time' => 'Full Time',
        'part-time' => 'Part Time',
        'contract' => 'Contract',
        'temporary' => 'Temporary',
        'internship' => 'Internship',
        'freelance' => 'Freelance'
    );

    ?>
    <form method="post" enctype="multipart/form-data" class="job-submit-form">
        <?php wp_nonce_field( 'job_submit_action', 'job_submit_nonce' ); ?>
        
        <div class="form-field">
            <label for="job_title">Job Title *</label>
            <input type="text" name="job_title" id="job_title" required 
                   value="<?php echo esc_attr( $_POST['job_title'] ?? '' ); ?>">
        </div>

        <div class="form-field">
            <label for="job_description">Job Description *</label>
            <textarea name="job_description" id="job_description" rows="6" required><?php echo esc_textarea( $_POST['job_description'] ?? '' ); ?></textarea>
        </div>

        <div class="form-field">
            <label for="company">Company *</label>
            <input type="text" name="company" id="company" required 
                   value="<?php echo esc_attr( $_POST['company'] ?? '' ); ?>">
        </div>

        <div class="form-field">
            <label for="location">Location *</label>
            <input type="text" name="location" id="location" required 
                   value="<?php echo esc_attr( $_POST['location'] ?? '' ); ?>">
        </div>

        <div class="form-field">
            <label for="job_type">Job Type *</label>
            <select name="job_type" id="job_type" required>
                <option value="">Select Job Type</option>
                <?php foreach ( $job_types as $value => $label ) : ?>
                    <option value="<?php echo esc_attr( $value ); ?>" 
                            <?php selected( $_POST['job_type'] ?? '', $value ); ?>>
                        <?php echo esc_html( $label ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-field">
            <label for="salary">Salary</label>
            <input type="text" name="salary" id="salary" 
                   value="<?php echo esc_attr( $_POST['salary'] ?? '' ); ?>">
        </div>

        <div class="form-field">
            <label for="apply_url">Apply URL</label>
            <input type="url" name="apply_url" id="apply_url" 
                   value="<?php echo esc_attr( $_POST['apply_url'] ?? '' ); ?>">
        </div>

        <div class="form-field">
            <label for="expiry_date">Expiry Date</label>
            <input type="date" name="expiry_date" id="expiry_date" 
                   value="<?php echo esc_attr( $_POST['expiry_date'] ?? '' ); ?>">
        </div>

        <div class="form-field">
            <label for="job_category">Job Category</label>
            <select name="job_category" id="job_category">
                <option value="">Select Category</option>
                <?php foreach ( $job_categories as $category ) : ?>
                    <option value="<?php echo esc_attr( $category->term_id ); ?>" 
                            <?php selected( $_POST['job_category'] ?? '', $category->term_id ); ?>>
                        <?php echo esc_html( $category->name ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-field">
            <label for="logo">Company Logo</label>
            <input type="file" name="logo" id="logo" accept="image/*">
            <small>Accepted formats: JPG, PNG, GIF</small>
        </div>

        <div class="form-field">
            <input type="submit" name="submit_job" value="Submit Job" class="submit-button">
        </div>
    </form>
    <?php

    return ob_get_clean();
}

add_shortcode( 'job_submit', 'instawp_job_submit_shortcode' );

/**
 * Job list shortcode
 */
function instawp_job_list_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'posts_per_page' => 10,
    ), $atts, 'job_list' );

    // Get current page for pagination
    $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;

    // Build query arguments
    $args = array(
        'post_type'      => 'job',
        'post_status'    => 'publish',
        'posts_per_page' => intval( $atts['posts_per_page'] ),
        'paged'          => $paged,
        'meta_query'     => array(),
    );

    // Search filter
    if ( ! empty( $_GET['s'] ) ) {
        $args['s'] = sanitize_text_field( $_GET['s'] );
    }

    // Job category filter
    if ( ! empty( $_GET['job_category'] ) ) {
        $args['tax_query'] = array(
            array(
                'taxonomy' => 'job_category',
                'field'    => 'slug',
                'terms'    => sanitize_text_field( $_GET['job_category'] ),
            ),
        );
    }

    // Location filter
    if ( ! empty( $_GET['location'] ) ) {
        $args['meta_query'][] = array(
            'key'     => 'location',
            'value'   => sanitize_text_field( $_GET['location'] ),
            'compare' => 'LIKE',
        );
    }

    // Job type filter
    if ( ! empty( $_GET['job_type'] ) ) {
        $args['meta_query'][] = array(
            'key'     => 'job_type',
            'value'   => sanitize_text_field( $_GET['job_type'] ),
            'compare' => '=',
        );
    }

    // Hide expired jobs
    $today = date( 'Y-m-d' );
    $args['meta_query'][] = array(
        'relation' => 'OR',
        array(
            'key'     => 'expiry_date',
            'value'   => $today,
            'compare' => '>=',
            'type'    => 'DATE',
        ),
        array(
            'key'     => 'expiry_date',
            'compare' => 'NOT EXISTS',
        ),
        array(
            'key'     => 'expiry_date',
            'value'   => '',
            'compare' => '=',
        ),
    );

    // Set relation for meta_query if we have multiple conditions
    if ( count( $args['meta_query'] ) > 1 ) {
        $args['meta_query']['relation'] = 'AND';
    }

    $job_query = new WP_Query( $args );

    ob_start();

    if ( $job_query->have_posts() ) {
        echo '<div class="job-list">';
        
        while ( $job_query->have_posts() ) {
            $job_query->the_post();
            
            $job_id = get_the_ID();
            $company = get_post_meta( $job_id, 'company', true );
            $location = get_post_meta( $job_id, 'location', true );
            $salary = get_post_meta( $job_id, 'salary', true );
            $job_type = get_post_meta( $job_id, 'job_type', true );
            $apply_url = get_post_meta( $job_id, 'apply_url', true );
            $logo_id = get_post_meta( $job_id, 'logo_id', true );
            $expiry_date = get_post_meta( $job_id, 'expiry_date', true );
            
            // Get job categories
            $categories = get_the_terms( $job_id, 'job_category' );
            $category_names = array();
            if ( $categories && ! is_wp_error( $categories ) ) {
                foreach ( $categories as $category ) {
                    $category_names[] = $category->name;
                }
            }
            
            ?>
            <div class="job-card" data-job-id="<?php echo esc_attr( $job_id ); ?>">
                <div class="job-card-header">
                    <div class="job-logo">
                        <?php if ( $logo_id ) : ?>
                            <?php echo wp_get_attachment_image( $logo_id, 'thumbnail', false, array( 'alt' => esc_attr( $company ) ) ); ?>
                        <?php endif; ?>
                    </div>
                    <div class="job-title-company">
                        <h3 class="job-title">
                            <a href="<?php echo esc_url( get_permalink() ); ?>"><?php echo esc_html( get_the_title() ); ?></a>
                        </h3>
                        <div class="job-company"><?php echo esc_html( $company ); ?></div>
                    </div>
                </div>
                
                <div class="job-meta">
                    <?php if ( $location ) : ?>
                        <span class="job-location"><?php echo esc_html( $location ); ?></span>
                    <?php endif; ?>
                    
                    <?php if ( $job_type ) : ?>
                        <span class="job-type"><?php echo esc_html( ucwords( str_replace( '-', ' ', $job_type ) ) ); ?></span>
                    <?php endif; ?>
                    
                    <?php if ( $salary ) : ?>
                        <span class="job-salary"><?php echo esc_html( $salary ); ?></span>
                    <?php endif; ?>
                    
                    <?php if ( ! empty( $category_names ) ) : ?>
                        <span class="job-categories"><?php echo esc_html( implode( ', ', $category_names ) ); ?></span>
                    <?php endif; ?>
                </div>
                
                <div class="job-excerpt">
                    <?php echo wp_trim_words( get_the_content(), 20, '...' ); ?>
                </div>
                
                <div class="job-actions">
                    <?php if ( $apply_url ) : ?>
                        <a href="<?php echo esc_url( $apply_url ); ?>" target="_blank" rel="noopener" class="apply-button">
                            Apply Now
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo esc_url( get_permalink() ); ?>" class="view-job-button">
                        View Details
                    </a>
                </div>
                
                <?php if ( $expiry_date ) : ?>
                    <div class="job-expiry">
                        <small>Expires: <?php echo esc_html( date( 'F j, Y', strtotime( $expiry_date ) ) ); ?></small>
                    </div>
                <?php endif; ?>
            </div>
            <?php
        }
        
        echo '</div>';
        
        // Pagination
        $pagination_args = array(
            'total'   => $job_query->max_num_pages,
            'current' => $paged,
            'format'  => '?paged=%#%',
            'show_all' => false,
            'end_size' => 1,
            'mid_size' => 2,
            'prev_next' => true,
            'prev_text' => __( '&laquo; Previous' ),
            'next_text' => __( 'Next &raquo;' ),
            'type' => 'plain',
        );
        
        // Preserve GET parameters in pagination links
        $get_params = $_GET;
        if ( isset( $get_params['paged'] ) ) {
            unset( $get_params['paged'] );
        }
        if ( ! empty( $get_params ) ) {
            $pagination_args['add_args'] = $get_params;
        }
        
        if ( $job_query->max_num_pages > 1 ) {
            echo '<div class="job-pagination">';
            echo paginate_links( $pagination_args );
            echo '</div>';
        }
        
    } else {
        echo '<div class="no-jobs-found">';
        echo '<p>No jobs found matching your criteria.</p>';
        echo '</div>';
    }

    wp_reset_postdata();

    return ob_get_clean();
}

add_shortcode( 'job_list', 'instawp_job_list_shortcode' );

/**
 * Add meta boxes for job posts
 */
function instawp_add_job_meta_boxes() {
    add_meta_box(
        'job-details',
        'Job Details',
        'instawp_job_meta_box_callback',
        'job',
        'normal',
        'high'
    );
}

add_action( 'add_meta_boxes', 'instawp_add_job_meta_boxes' );

/**
 * Job meta box callback function
 */
function instawp_job_meta_box_callback( $post ) {
    // Add nonce for security
    wp_nonce_field( basename( __FILE__ ), 'job_meta_nonce' );

    // Get current values
    $company = get_post_meta( $post->ID, 'company', true );
    $location = get_post_meta( $post->ID, 'location', true );
    $salary = get_post_meta( $post->ID, 'salary', true );
    $job_type = get_post_meta( $post->ID, 'job_type', true );
    $apply_url = get_post_meta( $post->ID, 'apply_url', true );
    $logo_id = get_post_meta( $post->ID, 'logo_id', true );
    $expiry_date = get_post_meta( $post->ID, 'expiry_date', true );

    // Job types
    $job_types = array(
        'full-time' => 'Full Time',
        'part-time' => 'Part Time',
        'contract' => 'Contract',
        'temporary' => 'Temporary',
        'internship' => 'Internship',
        'freelance' => 'Freelance'
    );

    ?>
    <table class="form-table">
        <tr>
            <th><label for="company">Company Name</label></th>
            <td>
                <input type="text" id="company" name="company" value="<?php echo esc_attr( $company ); ?>" size="50" />
            </td>
        </tr>
        
        <tr>
            <th><label for="location">Location</label></th>
            <td>
                <input type="text" id="location" name="location" value="<?php echo esc_attr( $location ); ?>" size="50" />
            </td>
        </tr>
        
        <tr>
            <th><label for="salary">Salary</label></th>
            <td>
                <input type="text" id="salary" name="salary" value="<?php echo esc_attr( $salary ); ?>" size="30" />
                <p class="description">e.g., $50,000 - $70,000, $25/hour, etc.</p>
            </td>
        </tr>
        
        <tr>
            <th><label for="job_type">Job Type</label></th>
            <td>
                <select id="job_type" name="job_type">
                    <option value="">Select Job Type</option>
                    <?php foreach ( $job_types as $value => $label ) : ?>
                        <option value="<?php echo esc_attr( $value ); ?>" <?php selected( $job_type, $value ); ?>>
                            <?php echo esc_html( $label ); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </td>
        </tr>
        
        <tr>
            <th><label for="apply_url">Apply URL</label></th>
            <td>
                <input type="url" id="apply_url" name="apply_url" value="<?php echo esc_attr( $apply_url ); ?>" size="50" />
                <p class="description">URL where applicants can apply for this job</p>
            </td>
        </tr>
        
        <tr>
            <th><label for="expiry_date">Expiry Date</label></th>
            <td>
                <input type="date" id="expiry_date" name="expiry_date" value="<?php echo esc_attr( $expiry_date ); ?>" />
                <p class="description">Leave blank if the job doesn't expire</p>
            </td>
        </tr>
        
        <tr>
            <th><label for="logo_upload">Company Logo</label></th>
            <td>
                <div id="logo_preview">
                    <?php if ( $logo_id ) : ?>
                        <div class="logo-preview">
                            <?php echo wp_get_attachment_image( $logo_id, 'thumbnail' ); ?>
                            <p><a href="#" class="remove-logo">Remove logo</a></p>
                        </div>
                    <?php endif; ?>
                </div>
                <input type="hidden" id="logo_id" name="logo_id" value="<?php echo esc_attr( $logo_id ); ?>" />
                <button type="button" class="button" id="upload_logo_button" <?php echo $logo_id ? 'style="display:none;"' : ''; ?>>
                    Upload Logo
                </button>
            </td>
        </tr>
    </table>

    <script>
    jQuery(document).ready(function($) {
        var mediaUploader;
        
        $('#upload_logo_button').click(function(e) {
            e.preventDefault();
            
            if (mediaUploader) {
                mediaUploader.open();
                return;
            }
            
            mediaUploader = wp.media({
                title: 'Choose Company Logo',
                button: {
                    text: 'Choose Logo'
                },
                multiple: false,
                library: {
                    type: 'image'
                }
            });
            
            mediaUploader.on('select', function() {
                var attachment = mediaUploader.state().get('selection').first().toJSON();
                $('#logo_id').val(attachment.id);
                $('#logo_preview').html('<div class="logo-preview"><img src="' + attachment.sizes.thumbnail.url + '" style="max-width: 150px;" /><p><a href="#" class="remove-logo">Remove logo</a></p></div>');
                $('#upload_logo_button').hide();
            });
            
            mediaUploader.open();
        });
        
        $(document).on('click', '.remove-logo', function(e) {
            e.preventDefault();
            $('#logo_id').val('');
            $('#logo_preview').html('');
            $('#upload_logo_button').show();
        });
    });
    </script>
    <?php
}

/**
 * Save job meta box data
 */
function instawp_save_job_meta( $post_id ) {
    // Check if nonce is set
    if ( ! isset( $_POST['job_meta_nonce'] ) ) {
        return;
    }

    // Verify nonce
    if ( ! wp_verify_nonce( $_POST['job_meta_nonce'], basename( __FILE__ ) ) ) {
        return;
    }

    // Check if user has permission to edit post
    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    // Check if this is an autosave
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    // Check post type
    if ( get_post_type( $post_id ) !== 'job' ) {
        return;
    }

    // Save meta fields
    $meta_fields = array( 'company', 'location', 'salary', 'job_type', 'apply_url', 'logo_id', 'expiry_date' );
    
    foreach ( $meta_fields as $field ) {
        if ( isset( $_POST[ $field ] ) ) {
            $value = $_POST[ $field ];
            
            // Apply appropriate sanitization based on field
            switch ( $field ) {
                case 'company':
                case 'location':
                case 'salary':
                    $value = sanitize_text_field( $value );
                    break;
                case 'job_type':
                    $value = instawp_sanitize_job_type( $value );
                    break;
                case 'apply_url':
                    $value = esc_url_raw( $value );
                    break;
                case 'logo_id':
                    $value = absint( $value );
                    break;
                case 'expiry_date':
                    $value = instawp_sanitize_expiry_date( $value );
                    break;
            }
            
            update_post_meta( $post_id, $field, $value );
        }
    }
}

add_action( 'save_post', 'instawp_save_job_meta' );