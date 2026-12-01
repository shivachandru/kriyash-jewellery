<?php
$clientSettings = [
    'phone' => setting('phone', '+91 92821 46274'),
    'phoneDigits' => preg_replace('/\D/', '', setting('phone_digits', '919282146274')),
    'email' => setting('email', 'rajensmith@gmail.com'),
    'address' => setting('address', '32 Second Street, Anandam Nagar, Ramapuram, Chennai 600089'),
    'whatsappDigits' => preg_replace('/\D/', '', setting('whatsapp_digits', '919282146274')),
    'whatsappEnabled' => setting('whatsapp_enabled', '1') === '1' && preg_replace('/\D/', '', setting('whatsapp_digits', '919282146274')) !== '',
    'instagram' => setting('instagram_url', ''),
    'facebook' => setting('facebook_url', ''),
    'youtube' => setting('youtube_url', ''),
    'pinterest' => setting('pinterest_url', ''),
    'background' => preg_match('/^#[0-9a-fA-F]{6}$/', setting('background_color', '#07101b')) ? setting('background_color', '#07101b') : '#07101b',
    'csrf' => csrf_token(),
];
?><script>window.KriyashSite=<?=json_encode($clientSettings, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_AMP|JSON_HEX_QUOT)?>;</script><script src="site-settings.js"></script>
