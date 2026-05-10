<?php
// ============================================================
// admin/pages/settings.php  —  Site settings
// ============================================================
auth_require();

if (isset($_POST['save_settings'])) {
    $fields = ['site_name','slogan','game','founded','description','discord_url','social_twitter',
               'social_instagram','social_youtube','social_tiktok','social_twitch','marquee_text',
               'email','contact_phone','topup_url'];
    $data = [];
    foreach ($fields as $k) $data[$k] = trim($_POST[$k] ?? '');
    $data['discord_visible']  = isset($_POST['discord_visible'])  ? '1' : '0';
    $data['show_tournaments'] = isset($_POST['show_tournaments']) ? '1' : '0';
    $data['show_topup']       = isset($_POST['show_topup'])       ? '1' : '0';
    $data['show_sponsors']    = isset($_POST['show_sponsors'])    ? '1' : '0';
    settings_save($data);
    $msg = 'Settings disimpan.'; $msgType = 'success';
}

if (isset($_POST['change_password'])) {
    $currentUser = auth_username();
    $admin       = admin_find($currentUser);
    if ($admin && password_verify($_POST['old_password'] ?? '', $admin['password'])) {
        $np = $_POST['new_password'] ?? '';
        if (strlen($np) >= 6) {
            admin_update_password($currentUser, $np);
            $msg = 'Password berhasil diubah.'; $msgType = 'success';
        } else { $msg = 'Password minimal 6 karakter.'; $msgType = 'error'; }
    } else { $msg = 'Password lama salah.'; $msgType = 'error'; }
}

$settings = settings_get_all();
