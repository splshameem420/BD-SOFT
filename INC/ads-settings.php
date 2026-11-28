<?php
/**
 * Multi-Network Ads Setting - Full Final Code (Fixed)
 * - Google AdSense runs independently
 * - Non-AdSense networks (Adsterra, Monetag): if the network's "Enable" is unchecked,
 *   its ad slots remain Deactive
 * - When Monetag's "1. Malti Tag" is Active, Monetag's other slots become Deactive
 * - bd_soft_ads('slot') auto-detects the Active network for that slot
 * - [bd_soft_ads slot="..."] works dynamically for any slot
 * - Malti Tag is printed automatically in <head> only (never twice)
 *
 * @package BD_Soft
 */

if (!defined('ABSPATH')) {
    exit;
}

// Admin Dushboard Setting
add_action('admin_menu', function () {
    add_menu_page(
        'Ads Settings',
        'ADS SETTING',
        'manage_options',
        'bdsoft-ads-setting',
        'bdsoft_ads_page_html',
        'dashicons-megaphone',
        26
    );
});

// Div Inline Style
function bdsoft_div_style($type = 'card', $accent = '#1a73e8', $is_locked = false, $bg = '#ffffff')
{
    if ('card' === $type) {
        return 'border:1px solid #d0d7de; border-left:5px solid ' . $accent . '; border-radius:10px; background:#ffffff; overflow:hidden; margin-bottom:22px;';
    }

    if ('header' === $type) {
        return 'background:' . $bg . '; padding:12px 16px; display:flex; align-items:center; justify-content:space-between; border-bottom:1px solid #e2e8f0;';
    }

    if ('body' === $type) {
        return 'padding:16px; display:grid; gap:16px; background:#ffffff;';
    }

    if ('group' === $type) {
        return 'border:1px solid #cbd5e1; border-radius:8px; background:' . $bg . '; padding:12px; display:grid; gap:12px;';
    }

    if ('slot' === $type) {
        if ($is_locked) {
            return 'border:1px solid #cbd5e1; border-radius:8px; background:#f1f5f9; padding:10px; opacity:0.55; transition:opacity 0.2s ease, background-color 0.2s ease;';
        }
        return 'border:1px solid #e2e8f0; border-radius:8px; background:' . $bg . '; padding:10px; opacity:1; transition:opacity 0.2s ease, background-color 0.2s ease;';
    }

    return '';
}

// Imline Style
function bdsoft_ta_style($color = '#1a73e8')
{
    $base = 'width:100%; font-family:monospace; font-size:13px; border-radius:6px; border:1px solid #cbd5e1; padding:9px 11px; background:#ffffff; box-sizing:border-box;';
    $focus = "this.style.borderColor='" . esc_js($color) . "'; this.style.boxShadow='0 0 0 1px " . esc_js($color) . "';";
    $blur = "this.style.borderColor='#cbd5e1'; this.style.boxShadow='none';";
    return array('style' => $base, 'focus' => $focus, 'blur' => $blur);
}

// Ads Network Arry List
function bdsoft_non_adsense_networks()
{
    return array('adsterra', 'monetag');
}

// Ads Network Selection Function
function bdsoft_get_active_slot_owner($slot)
{
    $slot = sanitize_key($slot);
    $owners = get_option('bdsoft_active_slot_owners', array());
    if (!is_array($owners)) {
        $owners = array();
    }
    $list = bdsoft_non_adsense_networks();

    if (array_key_exists($slot, $owners)) {
        $saved = sanitize_key($owners[$slot]);
        if ('' === $saved) {
            return '';
        }
        if (in_array($saved, $list, true)) {
            return $saved;
        }
    }

    foreach ($list as $nk) {
        $d = get_option('bdsoft_' . $nk . '_data', array());
        if (!empty(trim($d[$slot] ?? ''))) {
            return $nk;
        }
    }

    return '';
}

// Maltitag Cheker
function bdsoft_is_monetag_multitag_active()
{
    $monetag = get_option('bdsoft_monetag_data', array());
    if (empty($monetag['enabled'])) {
        return false;
    }
    return ('monetag' === bdsoft_get_active_slot_owner('maltitag'));
}

// Div/Slote Section 
function bdsoft_render_exclusive_slot($net, $slot, $title, $rows, $placeholder, $accent_color, $active_bg = '#ffffff', $shortcode_hint = '')
{
    $net = sanitize_key($net);
    $slot = sanitize_key($slot);
    $data = get_option('bdsoft_' . $net . '_data', array());
    $net_enabled = !empty($data['enabled']);
    $owner_net = bdsoft_get_active_slot_owner($slot);
    $is_slot_active = ($net_enabled && $owner_net === $net);

    if ('monetag' === $net && 'maltitag' !== $slot && bdsoft_is_monetag_multitag_active()) {
        $is_slot_active = false;
    }

    $is_locked = (!$is_slot_active);
    $ta = bdsoft_ta_style($accent_color);
    $div_css = bdsoft_div_style('slot', $accent_color, $is_locked, $active_bg);

    $track_bg = $is_slot_active ? $accent_color : '#cbd5e1';
    $knob_pos = $is_slot_active ? 'translateX(18px)' : 'translateX(0px)';
    ?>
    <div id="bdsoft-slot-box-<?php echo esc_attr($net . '-' . $slot); ?>" class="bdsoft-exclusive-slot"
        data-net="<?php echo esc_attr($net); ?>" data-slot="<?php echo esc_attr($slot); ?>"
        data-active-bg="<?php echo esc_attr($active_bg); ?>" data-accent="<?php echo esc_attr($accent_color); ?>"
        style="<?php echo esc_attr($div_css); ?>">
        <div
            style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:6px; flex-wrap:wrap;">
            <label style="font-weight:700; color:#0f172a; margin:0;">
                <?php echo esc_html($title); ?>
                <?php if ('' !== $shortcode_hint): ?>
                    <code
                        style="background:#f8fafc; padding:1px 5px; border-radius:4px; border:1px solid #cbd5e1; font-size:11px; font-weight:400;"><?php echo esc_html($shortcode_hint); ?></code>
                <?php endif; ?>
            </label>

            <div style="display:flex; align-items:center; gap:8px;">
                <button type="button" role="switch" aria-checked="<?php echo $is_slot_active ? 'true' : 'false'; ?>"
                    class="bdsoft-slot-switch" data-net="<?php echo esc_attr($net); ?>"
                    data-slot="<?php echo esc_attr($slot); ?>"
                    style="position:relative; width:40px; height:22px; border-radius:999px; border:none; padding:2px; cursor:pointer; background:<?php echo esc_attr($track_bg); ?>; transition:background-color 0.2s ease; display:inline-flex; align-items:center; flex-shrink:0;">
                    <span class="bdsoft-switch-knob"
                        style="width:18px; height:18px; border-radius:50%; background:#ffffff; box-shadow:0 1px 2px rgba(0,0,0,0.2); transform:<?php echo esc_attr($knob_pos); ?>; transition:transform 0.2s ease; display:block;"></span>
                </button>

                <span class="bdsoft-slot-badge"
                    style="font-size:11px; font-weight:700; padding:2px 8px; border-radius:4px; background:#ffffff; border:1px solid #cbd5e1; color:<?php echo $is_slot_active ? esc_attr($accent_color) : '#dc2626'; ?>;">
                    <?php echo $is_slot_active ? 'Active' : 'Deactive'; ?>
                </span>
            </div>
        </div>

        <textarea name="<?php echo esc_attr($net . '[' . $slot . ']'); ?>" rows="<?php echo esc_attr((string) $rows); ?>"
            placeholder="<?php echo esc_attr($placeholder); ?>" <?php disabled($is_locked); ?>
            style="<?php echo esc_attr($ta['style']); ?>" onfocus="<?php echo esc_attr($ta['focus']); ?>"
            onblur="<?php echo esc_attr($ta['blur']); ?>"><?php echo esc_textarea($data[$slot] ?? ''); ?></textarea>
    </div>
    <?php
}

// Adsense Section
function bdsoft_adsense_card()
{
    $data = get_option('bdsoft_adsense_data', array());
    $ta = bdsoft_ta_style('#1a73e8');
    ?>
    <div style="<?php echo esc_attr(bdsoft_div_style('card', '#1a73e8')); ?>">
        <div style="<?php echo esc_attr(bdsoft_div_style('header', '#1a73e8', false, '#e8f0fe')); ?>">
            <h2 style="margin:0; font-size:16px; font-weight:700; color:#0f172a;">Google AdSense</h2>
            <label
                style="font-weight:700; background:#ffffff; padding:4px 10px; border-radius:5px; border:1px solid #cbd5e1; cursor:pointer;">
                <input type="checkbox" name="adsense[enabled]" value="1" <?php checked(!empty($data['enabled'])); ?> />
                Enable
            </label>
        </div>

        <div style="<?php echo esc_attr(bdsoft_div_style('body', '#1a73e8')); ?>">
            <div style="border:1px solid #bfdbfe; border-radius:8px; background:#f8fbff; padding:12px;">
                <strong style="display:block; margin-bottom:8px; color:#1e3a8a;">1. Verification / Auto Ads</strong>
                <textarea name="adsense[auto_ads]" rows="3" placeholder="AdSense Verification Code..."
                    style="<?php echo esc_attr($ta['style']); ?>" onfocus="<?php echo esc_attr($ta['focus']); ?>"
                    onblur="<?php echo esc_attr($ta['blur']); ?>"><?php echo esc_textarea($data['auto_ads'] ?? ''); ?></textarea>
            </div>
        </div>
    </div>
    <?php
}

// Adestra Section
function bdsoft_adsterra_card()
{
    $data = get_option('bdsoft_adsterra_data', array());
    ?>
    <div style="<?php echo esc_attr(bdsoft_div_style('card', '#0d9488')); ?>">
        <div style="<?php echo esc_attr(bdsoft_div_style('header', '#0d9488', false, '#ccfbf1')); ?>">
            <h2 style="margin:0; font-size:16px; font-weight:700; color:#0f172a;">Adsterra</h2>
            <label
                style="font-weight:700; background:#ffffff; padding:4px 10px; border-radius:5px; border:1px solid #cbd5e1; cursor:pointer;">
                <input type="checkbox" class="bdsoft-net-enable-checkbox" data-net="adsterra" name="adsterra[enabled]"
                    value="1" <?php checked(!empty($data['enabled'])); ?> />
                Enable
            </label>
        </div>

        <div style="<?php echo esc_attr(bdsoft_div_style('body', '#0d9488')); ?>">
            <div style="<?php echo esc_attr(bdsoft_div_style('group', '#0d9488', false, '#f0fdfa')); ?>">
                <?php bdsoft_render_exclusive_slot('adsterra', 'popunder', '1. Popunder', 2, 'Popunder ad code...', '#0d9488', '#ffffff'); ?>
            </div>

            <div style="<?php echo esc_attr(bdsoft_div_style('group', '#0d9488', false, '#f8fafc')); ?>">
                <?php bdsoft_render_exclusive_slot('adsterra', 'banner', '2. Banner', 2, 'In Page Push ad code...', '#0d9488', '#ffffff'); ?>
            </div>

            <div style="<?php echo esc_attr(bdsoft_div_style('group', '#0d9488', false, '#f8fafc')); ?>">
                <?php bdsoft_render_exclusive_slot('adsterra', 'native', '3. Native Banner', 2, 'Native banner ad code...', '#0d9488', '#ffffff'); ?>
            </div>

            <div style="<?php echo esc_attr(bdsoft_div_style('group', '#0d9488', false, '#f8fafc')); ?>">
                <?php bdsoft_render_exclusive_slot('adsterra', 'socialbar', '4. Social Bar', 2, 'Social Bar ad code...', '#0d9488', '#ffffff'); ?>
            </div>

            <div style="<?php echo esc_attr(bdsoft_div_style('group', '#0d9488', false, '#f8fafc')); ?>">
                <?php bdsoft_render_exclusive_slot('adsterra', 'smartlink', '5. Smart Link', 2, 'Smartlink code...', '#0d9488', '#ffffff'); ?>
            </div>
        </div>
    </div>
    <?php
}

// Monetag Section
function bdsoft_monetag_card()
{
    $data = get_option('bdsoft_monetag_data', array());
    $ta = bdsoft_ta_style('#7c3aed');
    ?>
    <div style="<?php echo esc_attr(bdsoft_div_style('card', '#7c3aed')); ?>">
        <div style="<?php echo esc_attr(bdsoft_div_style('header', '#7c3aed', false, '#ede9fe')); ?>">
            <h2 style="margin:0; font-size:16px; font-weight:700; color:#0f172a;">Monetag</h2>
            <label
                style="font-weight:700; background:#ffffff; padding:4px 10px; border-radius:5px; border:1px solid #cbd5e1; cursor:pointer;">
                <input type="checkbox" class="bdsoft-net-enable-checkbox" data-net="monetag" name="monetag[enabled]"
                    value="1" <?php checked(!empty($data['enabled'])); ?> />
                Enable
            </label>
        </div>

        <div style="<?php echo esc_attr(bdsoft_div_style('body', '#7c3aed')); ?>">
            <!-- Site Verification -->
            <div style="border:1px solid #cbd5e1; border-radius:8px; background:#f8fafc; padding:12px;">
                <strong style="display:block; margin-bottom:8px; color:#0f172a;">Site Verification</strong>
                <textarea name="monetag[verification]" rows="2" placeholder="Monetag site verification meta/script..."
                    style="<?php echo esc_attr($ta['style']); ?>" onfocus="<?php echo esc_attr($ta['focus']); ?>"
                    onblur="<?php echo esc_attr($ta['blur']); ?>"><?php echo esc_textarea($data['verification'] ?? ''); ?></textarea>
            </div>

            <!-- ১. Malti Tag -->
            <div style="<?php echo esc_attr(bdsoft_div_style('group', '#7c3aed', false, '#f5f3ff')); ?>">
                <?php bdsoft_render_exclusive_slot('monetag', 'maltitag', '1. Malti Tag', 3, 'Maltitag code...', '#7c3aed', '#ffffff'); ?>
            </div>

            <!-- ২. Popunder -->
            <div style="<?php echo esc_attr(bdsoft_div_style('group', '#7c3aed', false, '#f5f3ff')); ?>">
                <?php bdsoft_render_exclusive_slot('monetag', 'popunder', '2. Popunder', 3, 'Popunder code...', '#7c3aed', '#ffffff'); ?>
            </div>

            <!-- ৩ থেকে ৬. বাকি স্লট -->
            <div style="<?php echo esc_attr(bdsoft_div_style('group', '#7c3aed', false, '#f8fafc')); ?>">
                <?php bdsoft_render_exclusive_slot('monetag', 'banner', '3. Banner', 2, 'In Page Push (Banner) code...', '#7c3aed', '#ffffff'); ?>
            </div>

            <div style="<?php echo esc_attr(bdsoft_div_style('group', '#7c3aed', false, '#f8fafc')); ?>">
                <?php bdsoft_render_exclusive_slot('monetag', 'native', '4. Native Banner', 2, 'Vignette banner code...', '#7c3aed', '#ffffff'); ?>
            </div>

            <div style="<?php echo esc_attr(bdsoft_div_style('group', '#7c3aed', false, '#f8fafc')); ?>">
                <?php bdsoft_render_exclusive_slot('monetag', 'socialbar', '5. Social Bar', 2, 'Push notifications code...', '#7c3aed', '#ffffff'); ?>
            </div>

            <div style="<?php echo esc_attr(bdsoft_div_style('group', '#7c3aed', false, '#f8fafc')); ?>">
                <?php bdsoft_render_exclusive_slot('monetag', 'smartlink', '6. Smart Link', 2, 'Direct Link Ads code...', '#7c3aed', '#ffffff'); ?>
            </div>
        </div>
    </div>
    <?php
}

// Admin Settongs
function bdsoft_ads_page_html()
{
    if (!current_user_can('manage_options')) {
        return;
    }

    $slot_keys = array('maltitag', 'popunder', 'banner', 'native', 'socialbar', 'smartlink');
    $owners = get_option('bdsoft_active_slot_owners', array());
    if (!is_array($owners)) {
        $owners = array();
    }

    if (isset($_POST['bdsoft_save_ads']) && check_admin_referer('bdsoft_ads_nonce')) {

        $a = (isset($_POST['adsense']) && is_array($_POST['adsense'])) ? $_POST['adsense'] : array();
        $t = (isset($_POST['adsterra']) && is_array($_POST['adsterra'])) ? $_POST['adsterra'] : array();
        $m = (isset($_POST['monetag']) && is_array($_POST['monetag'])) ? $_POST['monetag'] : array();

        update_option('bdsoft_adsense_data', array(
            'enabled' => !empty($a['enabled']) ? 1 : 0,
            'auto_ads' => trim(wp_unslash($a['auto_ads'] ?? '')),
        ));

        $prev_adsterra = get_option('bdsoft_adsterra_data', array());
        $prev_monetag = get_option('bdsoft_monetag_data', array());

        $adsterra_data = array(
            'enabled' => !empty($t['enabled']) ? 1 : 0,
        );
        foreach ($slot_keys as $sk) {
            $adsterra_data[$sk] = isset($t[$sk]) ? trim(wp_unslash($t[$sk])) : trim($prev_adsterra[$sk] ?? '');
        }

        $monetag_data = array(
            'enabled' => !empty($m['enabled']) ? 1 : 0,
            'verification' => trim(wp_unslash($m['verification'] ?? '')),
        );
        foreach ($slot_keys as $sk) {
            $monetag_data[$sk] = isset($m[$sk]) ? trim(wp_unslash($m[$sk])) : trim($prev_monetag[$sk] ?? '');
        }

        $posted_owners = (isset($_POST['active_slot_owner']) && is_array($_POST['active_slot_owner'])) ? $_POST['active_slot_owner'] : array();
        foreach ($slot_keys as $sk) {
            $chosen = sanitize_key($posted_owners[$sk] ?? '');
            if ('' !== $chosen && !in_array($chosen, bdsoft_non_adsense_networks(), true)) {
                $chosen = '';
            }
            $owners[$sk] = $chosen;
        }

        if (!empty($monetag_data['enabled']) && 'monetag' === ($owners['maltitag'] ?? '')) {
            foreach (array('popunder', 'banner', 'native', 'socialbar', 'smartlink') as $other_sk) {
                if ('monetag' === ($owners[$other_sk] ?? '')) {
                    $owners[$other_sk] = '';
                }
            }
        }

        update_option('bdsoft_adsterra_data', $adsterra_data);
        update_option('bdsoft_monetag_data', $monetag_data);
        update_option('bdsoft_active_slot_owners', $owners);

        echo '<div class="notice notice-success is-dismissible"><p><strong>Satting Saved!</strong></p></div>';
    }
    ?>
    <div style="max-width:900px; margin:16px 20px 20px 0; font-family:inherit;">
        <div style="margin-bottom:14px;">
            <h1 style="margin:0 0 6px 0; font-size:22px; font-weight:700; color:#0f172a;">ADS SETTING</h1>
        </div>

        <form method="post" action="">
            <?php wp_nonce_field('bdsoft_ads_nonce'); ?>

            <?php foreach ($slot_keys as $sk): ?>
                <input type="hidden" name="active_slot_owner[<?php echo esc_attr($sk); ?>]"
                    id="bdsoft-active-owner-<?php echo esc_attr($sk); ?>"
                    value="<?php echo esc_attr(bdsoft_get_active_slot_owner($sk)); ?>" />
            <?php endforeach; ?>

            <?php bdsoft_adsense_card(); ?>
            <?php bdsoft_adsterra_card(); ?>
            <?php bdsoft_monetag_card(); ?>
            <div style="padding-top:4px;">
                <button type="submit" name="bdsoft_save_ads"
                    style="background:#2271b1; color:#ffffff; border:1px solid #2271b1; border-radius:6px; padding:10px 20px; font-size:14px; font-weight:600; cursor:pointer;">Save
                    Settings</button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var slotBoxes = document.querySelectorAll('.bdsoft-exclusive-slot');
            var slotsMap = {};

            slotBoxes.forEach(function (box) {
                var slot = box.getAttribute('data-slot');
                if (!slotsMap[slot]) {
                    slotsMap[slot] = [];
                }
                slotsMap[slot].push(box);
            });

            function isNetEnabled(netKey) {
                var cb = document.querySelector('.bdsoft-net-enable-checkbox[data-net="' + netKey + '"]');
                return cb ? cb.checked : true;
            }

            function getOwnerValue(slotKey) {
                var hiddenInput = document.getElementById('bdsoft-active-owner-' + slotKey);
                return hiddenInput ? hiddenInput.value : '';
            }

            function setOwnerValue(slotKey, val) {
                var hiddenInput = document.getElementById('bdsoft-active-owner-' + slotKey);
                if (hiddenInput) {
                    hiddenInput.value = val;
                }
            }

            function applySlotGroupState(slotKey) {
                var activeNet = getOwnerValue(slotKey);
                var groupBoxes = slotsMap[slotKey] || [];
                var maltitagOn = isNetEnabled('monetag') && (getOwnerValue('maltitag') === 'monetag');

                groupBoxes.forEach(function (box) {
                    var net = box.getAttribute('data-net');
                    var slot = box.getAttribute('data-slot');
                    var activeBg = box.getAttribute('data-active-bg') || '#ffffff';
                    var accent = box.getAttribute('data-accent') || '#0f172a';
                    var ta = box.querySelector('textarea');
                    var badge = box.querySelector('.bdsoft-slot-badge');
                    var sw = box.querySelector('.bdsoft-slot-switch');
                    var knob = box.querySelector('.bdsoft-switch-knob');

                    var netIsOn = isNetEnabled(net);
                    var slotIsOn = (netIsOn && activeNet !== '' && net === activeNet);

                    if (net === 'monetag' && slot !== 'maltitag' && maltitagOn) {
                        slotIsOn = false;
                    }

                    var locked = (!slotIsOn);

                    if (ta) {
                        ta.disabled = locked;
                    }

                    if (locked) {
                        box.style.opacity = '0.55';
                        box.style.backgroundColor = '#f1f5f9';
                        box.style.borderColor = '#cbd5e1';
                    } else {
                        box.style.opacity = '1';
                        box.style.backgroundColor = activeBg;
                        box.style.borderColor = '#e2e8f0';
                    }

                    if (sw) {
                        sw.setAttribute('aria-checked', slotIsOn ? 'true' : 'false');
                        sw.style.backgroundColor = slotIsOn ? accent : '#cbd5e1';
                    }

                    if (knob) {
                        knob.style.transform = slotIsOn ? 'translateX(18px)' : 'translateX(0px)';
                    }

                    if (badge) {
                        badge.textContent = slotIsOn ? 'Active' : 'Deactive';
                        badge.style.color = slotIsOn ? accent : '#dc2626';
                    }
                });
            }

            function refreshAllSlots() {
                Object.keys(slotsMap).forEach(function (sKey) {
                    applySlotGroupState(sKey);
                });
            }

            document.querySelectorAll('.bdsoft-slot-switch').forEach(function (swBtn) {
                swBtn.addEventListener('click', function () {
                    var net = this.getAttribute('data-net');
                    var slot = this.getAttribute('data-slot');
                    var currentOn = (this.getAttribute('aria-checked') === 'true');

                    if (currentOn) {
                        setOwnerValue(slot, '');
                    } else {
                        var netCb = document.querySelector('.bdsoft-net-enable-checkbox[data-net="' + net + '"]');
                        if (netCb && !netCb.checked) {
                            netCb.checked = true;
                        }
                        setOwnerValue(slot, net);

                        // Monetag Maltitag Are On Other Slot Auto Off
                        if (net === 'monetag' && slot === 'maltitag') {
                            ['popunder', 'banner', 'native', 'socialbar', 'smartlink'].forEach(function (otherSlot) {
                                if (getOwnerValue(otherSlot) === 'monetag') {
                                    setOwnerValue(otherSlot, '');
                                }
                            });
                        }

                        // Monetag Maltitag Are On And Other Monetag Slot Are On Maltitag Are Auto Off
                        if (net === 'monetag' && slot !== 'maltitag') {
                            if (getOwnerValue('maltitag') === 'monetag') {
                                setOwnerValue('maltitag', '');
                            }
                        }
                    }

                    refreshAllSlots();
                });
            });

            document.querySelectorAll('.bdsoft-net-enable-checkbox').forEach(function (cb) {
                cb.addEventListener('change', refreshAllSlots);
            });

            refreshAllSlots();
        });
    </script>
    <?php
}

// Head Output Section
add_action('wp_head', function () {
    if (is_admin()) {
        return;
    }

    $adsense = get_option('bdsoft_adsense_data', array());
    $adsterra = get_option('bdsoft_adsterra_data', array());
    $monetag = get_option('bdsoft_monetag_data', array());

    // Adsense Verification
    if (!empty($adsense['enabled']) && !empty(trim($adsense['auto_ads'] ?? ''))) {
        echo "\n" . trim($adsense['auto_ads']) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }

    // Monetag Site Verification
    if (!empty($monetag['enabled']) && !empty(trim($monetag['verification'] ?? ''))) {
        echo "\n" . trim($monetag['verification']) . "\n";
    }

    // Maltitag 
    $multitag_active = bdsoft_is_monetag_multitag_active();
    if ($multitag_active && !empty(trim($monetag['maltitag'] ?? ''))) {
        echo "\n" . trim($monetag['maltitag']) . "\n"; 
        return;
    }

    // Popupunde with Non Adsense 
    $pop_owner = bdsoft_get_active_slot_owner('popunder');
    if ('adsterra' === $pop_owner && !empty($adsterra['enabled']) && !empty(trim($adsterra['popunder'] ?? ''))) {
        echo "\n" . trim($adsterra['popunder']) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    } elseif ('monetag' === $pop_owner && !empty($monetag['enabled']) && !empty(trim($monetag['popunder'] ?? ''))) {
        echo "\n" . trim($monetag['popunder']) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }
}, 20);


function bdsoft_show_ad($net = 'adsense', $slot = 'manual')
{
    if (is_admin()) {
        return;
    }

    $net = sanitize_key($net);
    $slot = sanitize_key($slot);

    if ('maltitag' === $slot || 'popunder' === $slot) {
        return;
    }

    $data = get_option('bdsoft_' . $net . '_data', array());

    if (empty($data['enabled'])) {
        return;
    }

    if ('adsense' !== $net && 'verification' !== $slot) {
        if ('monetag' === $net && bdsoft_is_monetag_multitag_active()) {
            return;
        }

        $owner = bdsoft_get_active_slot_owner($slot);
        if ('' === $owner || $owner !== $net) {
            return;
        }
    }

    $code = isset($data[$slot]) ? trim($data[$slot]) : '';
    if ('' !== $code) {
        echo "\n" . $code . "\n"; 
    }
}

// Adsense Manual
add_shortcode('bdsoft_ad', function ($atts) {
    $atts = shortcode_atts(
        array(
            'net' => 'adsense',
            'slot' => 'manual',
        ),
        $atts,
        'bdsoft_ad'
    );

    ob_start();
    bdsoft_show_ad($atts['net'], $atts['slot']);
    return ob_get_clean();
});

// Theme Call Function
function bd_soft_ads($slot = 'banner', $net = '')
{
    if (is_admin()) {
        return;
    }

    $slot = sanitize_key($slot);
    $net = sanitize_key($net);

    if ('' === $net) {
        if ('maltitag' !== $slot && bdsoft_is_monetag_multitag_active()) {
            return;
        }

        $owner = bdsoft_get_active_slot_owner($slot);
        if ('' === $owner) {
            return;
        }

        bdsoft_show_ad($owner, $slot);
        return;
    }

    bdsoft_show_ad($net, $slot);
}

// Shortcut
add_shortcode('bd_soft_ads', function ($atts) {
    $atts = shortcode_atts(
        array(
            'slot' => 'banner',
            'net' => '',
        ),
        $atts,
        'bd_soft_ads'
    );

    ob_start();
    bd_soft_ads($atts['slot'], $atts['net']);
    return ob_get_clean();
});