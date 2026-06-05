<div class="aacb-main">
    <div class="aacb-container">
        <div class="aacb-row">
            <?php
            $user_id = get_current_user_id();
            $user_info = get_userdata($user_id);
            if (!empty($message)) : ?>
                <div class="message notice <?php echo esc_attr($class); ?>">
                    <p><?php echo esc_attr($message); ?></p>
                </div>
            <?php endif; ?>
            <div class="aacb_settings" style="width:100%;" id="siteDetails" data-siteid="<?php echo esc_attr(get_option('aacb_siteID')); ?>">
                <div class="page-header">
                    <object style="max-width:250px;height:auto;margin:0 auto;" data="<?php echo AACB_IMG;?>logo.svg" type="image/svg+xml">
                        <img style="max-width:250px;height:auto;;margin:0 auto;" src="<?php echo AACB_IMG;?>logo.png" />
                    </object>
                    <h1><?php echo AACB_NAME; ?> <small>Plugin Configuration</small></h1>
                    <p class="lead">Let's make this WordPress website All Accessible</p>
                </div>

                <div class="aacb-col-6">
                    <div class="panel">
                        <?php if(!get_option('aacb_accountID')){ ?>
                            <p class="lead">Connect you AllAccessible account with your email in the form below. If you do not have an existing account, we will create a free 7 day trial for <?php echo get_bloginfo( 'name' ); ?>.</p>
                            <form class="aacb-form" id="AACB_trialForm">
<!--                                <p>Create a free 7 day trial for --><?php //echo get_bloginfo( 'name' ); ?><!--. All you need to do is verify your email below and hit submit. If you don't have an account, we'll automatically create one for you and email you a confirmation. If you already have an account, we'll add this site to your dashboard. We'll create a 7-day trial for your site.</p>-->
                                <div class="form-group">
                                    <label for="aacb_email">Your Email (Used to manage your AllAccessible account)</label>
                                    <input type="text" class="form-control" id="aacb_email" name="aacb_email" value="<?php echo esc_attr($user_info->user_email); ?>">
                                    <input type="hidden" name="aacb_url" id="aacb_url" value="<?php echo get_bloginfo('wpurl'); ?>">
                                </div>
                                <input class="btn btn-primary" type="submit" id="aacb-trial-btn" value="Connect">
                            </form>
                        <?php } else { ?>
                            <p><?php echo get_bloginfo('wpurl'); ?> is connected to AllAccessible under account <?php echo esc_attr(get_option('aacb_accountID')); ?></p>
                            <?php if($GLOBALS['aacb_siteOptions']){ ?>
                                <form class="aacb-form" id="AACB_optionsForm">
                                    <div class="form-group">
                                        <label for="buttonPosition">Select a default position for the Accessibility widget.</label>
                                        <select id="buttonPosition" name="buttonPosition">
                                            <option value="bottom-right" <?php if($GLOBALS['aacb_siteOptions']->buttonPosition == 'bottom-right'){?>selected<?php } ?>>Bottom Right</option>
                                            <option value="right-center" <?php if($GLOBALS['aacb_siteOptions']->buttonPosition == 'right-center'){?>selected<?php } ?>>Middle Right</option>
                                            <option value="top-right" <?php if($GLOBALS['aacb_siteOptions']->buttonPosition == 'top-right'){?>selected<?php } ?>>Top Right</option>
                                            <option value="bottom-center" <?php if($GLOBALS['aacb_siteOptions']->buttonPosition == 'bottom-center'){?>selected<?php } ?>>Bottom Center</option>
                                            <option value="bottom-left" <?php if($GLOBALS['aacb_siteOptions']->buttonPosition == 'bottom-left'){?>selected<?php } ?>>Bottom Left</option>
                                            <option value="left-center" <?php if($GLOBALS['aacb_siteOptions']->buttonPosition == 'left-center'){?>selected<?php } ?>>Middle Left</option>
                                            <option value="top-left" <?php if($GLOBALS['aacb_siteOptions']->buttonPosition == 'top-left'){?>selected<?php } ?>>Top Left</option>
                                        </select><br />
                                        <small>This setting allows you to position the widget in a spot that best fits your site's design. Individual users will still have the ability to override position with their own preference.</small>
                                    </div>
                                </form>
                                <div class="aacb_message" id="aacb_message"></div>
                            <?php } else { ?>
                                <p>You may need to reload this page if your widget options are not visible</p>
                            <?php } ?>
                            
                        <?php } ?>
                    </div>
                    <p style="padding-top:40px;"><strong><?php echo AACB_NAME; ?></strong> <i>Version <?php echo AACB_VERSION; ?></i><br />
                        Need Help? <a href="<?php echo AACB_SUPPORT; ?>" target="_blank">Contact Us</a></p>

                </div>
<!--                <div class="aacb-col-4">-->
<!--                    <div class="aacb_update_settings">-->
<!--                        <object style="max-width:250px;height:auto;margin:0 auto;" data="--><?php //echo AACB_IMG;?><!--logo.svg" type="image/svg+xml">-->
<!--                            <img style="max-width:250px;height:auto;;margin:0 auto;" src="--><?php //echo AACB_IMG;?><!--logo.png" />-->
<!--                        </object>-->
<!--                        [if lte IE 8]>-->
<!--                        <script charset="utf-8" type="text/javascript" src="//js.hsforms.net/forms/v2-legacy.js"></script>-->
<!--                        <![endif]-->
<!--                        <div style="max-width:250px;padding-top:40px;">-->
<!--                            <h4>Subscribe for updates!</h4>-->
<!--                            <script charset="utf-8" type="text/javascript" src="//js.hsforms.net/forms/shell.js"></script>-->
<!--                            <script>-->
<!--                                hbspt.forms.create({-->
<!--                                    region: "na1",-->
<!--                                    portalId: "21204468",-->
<!--                                    formId: "e1bc5b35-90c9-4a76-94d5-65b3a22eb622"-->
<!--                                });-->
<!--                            </script>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
            </div>
        </div>
    </div>
</div>