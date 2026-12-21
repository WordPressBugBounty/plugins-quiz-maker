<?php

if (!defined('ABSPATH')) exit; // Exit if accessed directly

$mcp_addon_url    = 'https://quiz-plugin.com/mcp-addon/?nowprocket&ver=' . AYS_QUIZ_UTM_VERSION . '&utm_source=dashboard&utm_medium=quiz-free&utm_campaign=mcp-addon-download';
$mcp_addon_doc    = 'https://quiz-plugin.com/downloads/model-context-protocol-addon/?utm_source=dashboard&utm_medium=quiz-free&utm_campaign=mcp-addon-' . AYS_QUIZ_UTM_VERSION;
$mcp_addon_learn  = 'https://quiz-plugin.com/downloads/model-context-protocol-addon/?utm_source=dashboard&utm_medium=quiz-free&utm_campaign=mcp-addon-learn-more-' . AYS_QUIZ_UTM_VERSION;
$mcp_addon_file   = $this->get_installed_mcp_addon();
$mcp_can_activate = $mcp_addon_file !== '' && current_user_can( 'activate_plugin', $mcp_addon_file );

$mcp_features = array(
    __('Create quizzes and questions from a prompt', 'quiz-maker'),
    __('Change quiz settings and styles', 'quiz-maker'),
    __('Read quiz results and statistics', 'quiz-maker'),
);

?>
<div class="wrap ays-quiz-mcp-addon-wrap">
    <div class="ays-quiz-heading-box" style="text-align: right;float:unset;">
        <div class="ays-quiz-wordpress-user-manual-box">
            <a href="<?php echo esc_url( $mcp_addon_doc ); ?>" target="_blank">
                <i class="ays_fa ays_fa_file_text" ></i>
                <span style="margin-left: 3px;text-decoration: underline;"><?php echo esc_html__("View Documentation", "quiz-maker"); ?></span>
            </a>
        </div>
    </div>
    <?php do_action('ays_quiz_sale_banner'); ?>
    <div class="ays-quiz-publish-container ays-quiz-mcp-addon-container">
        <div class="ays-quiz-publish-header">
            <h1 class="ays-quiz-publish-title"><?php echo esc_html(get_admin_page_title()); ?></h1>
            <p class="ays-quiz-publish-subtitle"><?php echo esc_html__('Install the MCP addon to create and manage your quizzes with AI.', 'quiz-maker'); ?></p>
        </div>
        <div class="ays-quiz-steps-card">
            <a href="<?php echo esc_url( $mcp_addon_doc ); ?>" target="_blank" class="ays-quiz-mcp-addon-doc" title="<?php echo esc_attr__('View Documentation', 'quiz-maker'); ?>" aria-label="<?php echo esc_attr__('View Documentation', 'quiz-maker'); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"></path><path d="M14 2v4a2 2 0 0 0 2 2h4"></path><path d="M16 13H8"></path><path d="M16 17H8"></path><path d="M10 9H8"></path></svg>
            </a>
            <div class="ays-quiz-mcp-addon-info">
                <div class="ays-quiz-mcp-addon-logo">
                    <img src="<?php echo esc_url(AYS_QUIZ_ADMIN_URL); ?>/images/icons/addon-model-context-protocol-mcp.png" alt="" width="104" height="104">
                </div>
                <div class="ays-quiz-mcp-addon-content">
                    <h2 class="ays-quiz-mcp-addon-title"><?php echo esc_html__('Model Context Protocol (MCP) Addon', 'quiz-maker'); ?></h2>
                    <p class="ays-quiz-mcp-addon-text"><?php echo esc_html__('Quiz Maker MCP addon connects your Quiz Maker plugin to Claude or ChatGPT, so you can create quizzes by just describing them in your prompt.', 'quiz-maker'); ?></p>
                    <ul class="ays-quiz-mcp-addon-features">
                        <?php foreach ( $mcp_features as $mcp_feature ) : ?>
                            <li>
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"></path></svg>
                                <?php echo esc_html( $mcp_feature ); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="ays-quiz-mcp-addon-action">
                        <?php if ( $mcp_can_activate ) : ?>
                            <a href="<?php echo esc_url( wp_nonce_url( self_admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $mcp_addon_file ) ), 'activate-plugin_' . $mcp_addon_file ) ); ?>" class="ays-quiz-mcp-addon-button"><?php echo esc_html__('Activate', 'quiz-maker'); ?></a>
                            <span class="ays-quiz-mcp-addon-note"><?php echo esc_html__('The addon is already installed. Activate it to start using MCP.', 'quiz-maker'); ?></span>
                        <?php else : ?>
                            <a href="<?php echo esc_url( $mcp_addon_url ); ?>" class="ays-quiz-mcp-addon-button">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><path d="m7 10 5 5 5-5"></path><path d="M12 15V3"></path></svg>
                                <?php echo esc_html__('Download', 'quiz-maker'); ?>
                            </a>
                            <a href="<?php echo esc_url( $mcp_addon_learn ); ?>" target="_blank" class="ays-quiz-mcp-addon-button ays-quiz-mcp-addon-button-secondary">
                                <?php echo esc_html__('Learn more', 'quiz-maker'); ?>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php if ( ! $mcp_can_activate ) : ?>
                <hr class="ays-quiz-step-divider">
                <h3 class="ays-quiz-steps-card-title ays-quiz-steps-card-title-center"><?php echo esc_html__('How to install', 'quiz-maker'); ?></h3>
                <ol class="ays-quiz-mcp-addon-steps">
                    <li>
                        <strong><?php echo esc_html__('Download', 'quiz-maker'); ?></strong>
                        <span><?php echo esc_html__('Click Download and save the addon ZIP file.', 'quiz-maker'); ?></span>
                    </li>
                    <li>
                        <strong><?php echo esc_html__('Install', 'quiz-maker'); ?></strong>
                        <span>
                            <?php
                            echo wp_kses(
                                sprintf(
                                    /* translators: %s: link to the Upload Plugin page. */
                                    __('Go to %s, choose the ZIP file and click Install Now.', 'quiz-maker'),
                                    '<a href="' . esc_url( self_admin_url( 'plugin-install.php?tab=upload' ) ) . '">' . esc_html__('Plugins > Add New > Upload Plugin', 'quiz-maker') . '</a>'
                                ),
                                array( 'a' => array( 'href' => array() ) )
                            );
                            ?>
                        </span>
                    </li>
                    <li>
                        <strong><?php echo esc_html__('Activate', 'quiz-maker'); ?></strong>
                        <span><?php echo esc_html__('Activate the addon, then open Quiz Maker > AI Builder (MCP) to connect your AI assistant.', 'quiz-maker'); ?></span>
                    </li>
                </ol>
            <?php endif; ?>
        </div>
    </div>
</div>
