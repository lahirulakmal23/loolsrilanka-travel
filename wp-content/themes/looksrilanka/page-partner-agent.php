<?php
/**
 * Template Name: Partner Agent (B2B)
 *
 * Landing page for travel agencies and tour operators. Every text and image is
 * an ACF field on the page. The application form is a Contact Form 7 shortcode
 * (field "Form shortcode"), or the page content when that field is empty; when
 * neither is set the travel-agent form from the Contact page is reused.
 */
get_header();

while ( have_posts() ) :
    the_post();
    $trust    = array_filter( array_map( function ( $row ) {
        return trim( (string) ( $row['text'] ?? '' ) );
    }, (array) ls_get( 'pa_trust' ) ) );
    $benefits = (array) ls_get( 'pa_benefits' );
    $steps    = (array) ls_get( 'pa_steps' );
    $quote    = trim( (string) ls_get( 'pa_testi_quote' ) );
    $side     = array_filter( array_map( 'trim', explode( "\n", (string) ls_get( 'pa_side_list' ) ) ) );
    $email    = trim( (string) ls_get( 'pa_email' ) ) ?: (string) ls_option( 'email_address' );
    $form     = ls_form( ls_get( 'pa_form_shortcode' ) );
    if ( ! $form && trim( get_the_content() ) ) {
        $form = '<div class="ls-form ls-prose">' . apply_filters( 'the_content', get_the_content() ) . '</div>';
    }
    if ( ! $form ) {
        $contact = get_page_by_path( 'contact-us' );
        $form    = $contact ? ls_form( ls_get( 'ct_agent_shortcode', $contact->ID ) ) : '';
    }
    $form_bg = ls_image( ls_get( 'pa_form_image' ), 'full', array( 'class' => 'ls-pa-form-img', 'alt' => '', 'sizes' => '100vw' ), false );

    $hero_buttons = '';
    $btn_1        = ls_link( ls_get( 'pa_hero_btn_1' ), 'ls-btn ls-btn-accent' );
    $btn_2        = ls_link( ls_get( 'pa_hero_btn_2' ), 'ls-btn ls-btn-outline' );
    if ( $btn_1 || $btn_2 ) {
        $hero_buttons = '<div class="ls-actions">' . $btn_1 . $btn_2 . '</div>';
    }
    ?>
    <main id="primary" class="ls-page ls-partner-page">
        <?php
        get_template_part( 'template-parts/page-hero', null, array(
            'kicker'  => ls_get( 'pa_hero_kicker' ),
            'heading' => ls_get( 'pa_hero_heading' ) ?: get_the_title(),
            'text'    => ls_get( 'pa_hero_text' ),
            'image'   => ls_get( 'pa_hero_image' ) ?: ( has_post_thumbnail() ? get_post_thumbnail_id() : '' ),
            'class'   => 'ls-page-hero-tall ls-pa-hero',
            'after'   => $hero_buttons,
        ) );
        ?>

        <?php if ( $trust ) : ?>
            <div class="ls-pa-trust">
                <ul class="ls-wrap">
                    <?php foreach ( $trust as $item ) : ?>
                        <li><?php echo esc_html( $item ); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ( $benefits ) : ?>
            <section class="ls-section ls-white" id="benefits">
                <div class="ls-wrap">
                    <?php
                    get_template_part( 'template-parts/section-head', null, array(
                        'kicker'  => ls_get( 'pa_benefits_kicker' ),
                        'heading' => ls_get( 'pa_benefits_heading' ),
                        'intro'   => ls_get( 'pa_benefits_text' ),
                    ) );
                    ?>
                    <div class="ls-grid ls-grid-4 ls-pa-benefits">
                        <?php foreach ( $benefits as $benefit ) : ?>
                            <div class="ls-pa-benefit">
                                <?php echo ls_icon( $benefit['icon'] ?? 'star' ); ?>
                                <h3><?php echo esc_html( $benefit['title'] ?? '' ); ?></h3>
                                <p><?php echo esc_html( $benefit['text'] ?? '' ); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <?php if ( $steps ) : ?>
            <section class="ls-section">
                <div class="ls-wrap">
                    <?php
                    get_template_part( 'template-parts/section-head', null, array(
                        'kicker'  => ls_get( 'pa_how_kicker' ),
                        'heading' => ls_get( 'pa_how_heading' ),
                    ) );
                    ?>
                    <ol class="ls-steps">
                        <?php foreach ( $steps as $i => $step ) : ?>
                            <li>
                                <span class="ls-step-num" aria-hidden="true"><?php echo esc_html( str_pad( $i + 1, 2, '0', STR_PAD_LEFT ) ); ?></span>
                                <h3><?php echo esc_html( $step['title'] ?? '' ); ?></h3>
                                <p><?php echo esc_html( $step['text'] ?? '' ); ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </div>
            </section>
        <?php endif; ?>

        <?php if ( $quote ) : ?>
            <section class="ls-section ls-white ls-pa-testi">
                <div class="ls-wrap">
                    <figure class="ls-pa-quote">
                        <div class="ls-pa-stars" aria-label="<?php esc_attr_e( '5 out of 5 stars', 'looksrilanka' ); ?>">★★★★★</div>
                        <blockquote><p><?php echo esc_html( $quote ); ?></p></blockquote>
                        <figcaption>
                            <?php if ( $photo = ls_get( 'pa_testi_photo' ) ) : ?>
                                <?php echo ls_image( $photo, 'thumbnail', array( 'class' => 'ls-pa-avatar', 'alt' => '', 'loading' => 'lazy' ), false ); ?>
                            <?php endif; ?>
                            <span>
                                <strong><?php echo esc_html( ls_get( 'pa_testi_name' ) ); ?></strong>
                                <small><?php echo esc_html( ls_get( 'pa_testi_trip' ) ); ?></small>
                            </span>
                        </figcaption>
                    </figure>
                </div>
            </section>
        <?php endif; ?>

        <section class="ls-section ls-pa-form-section<?php echo $form_bg ? ' has-image' : ''; ?>" id="partner-form">
            <?php echo $form_bg; ?>
            <div class="ls-wrap ls-pa-form-layout">
                <div class="ls-panel">
                    <?php if ( $h = ls_get( 'pa_form_heading' ) ) : ?><h2 class="ls-block-title"><?php echo esc_html( $h ); ?></h2><?php endif; ?>
                    <?php if ( $t = ls_get( 'pa_form_text' ) ) : ?><p class="ls-sub"><?php echo esc_html( $t ); ?></p><?php endif; ?>
                    <?php echo $form; // Built by ls_form() / the_content filters. ?>
                    <?php if ( $note = ls_get( 'pa_form_note' ) ) : ?><p class="ls-assure"><?php echo esc_html( $note ); ?></p><?php endif; ?>
                </div>
                <?php if ( $side || $email ) : ?>
                    <aside class="ls-pa-side">
                        <?php if ( $h = ls_get( 'pa_side_heading' ) ) : ?><h3><?php echo esc_html( $h ); ?></h3><?php endif; ?>
                        <?php if ( $side ) : ?>
                            <ul>
                                <?php foreach ( $side as $line ) : ?>
                                    <li><?php echo esc_html( $line ); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <?php if ( $email ) : ?>
                            <p class="ls-pa-email">
                                <?php echo esc_html( ls_get( 'pa_email_label' ) ?: __( 'Prefer email?', 'looksrilanka' ) ); ?>
                                <a href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a>
                            </p>
                        <?php endif; ?>
                    </aside>
                <?php endif; ?>
            </div>
        </section>
    </main>
    <?php
endwhile;

get_footer();
