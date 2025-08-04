<?php
function safe_folder($ip) {
    return preg_replace("/[^A-Za-z0-9\.]/", "_", $ip);
}
function get_client_ip() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) return $_SERVER['HTTP_CLIENT_IP'];
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) return trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0]);
    return $_SERVER['REMOTE_ADDR'];
}

$ip = safe_folder(get_client_ip());
$user_dir = "files/$ip";
$folders = ["photos", "videos", "audios", "maplink"];
if (!is_dir($user_dir)) {
    mkdir($user_dir, 0755, true);
    foreach ($folders as $f) mkdir("$user_dir/$f", 0755, true);
}

// Photo - save
if (isset($_FILES["photo"])) {
    $target_file = "$user_dir/photos/" . time() . ".jpg";
    move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file);
    // Save location as maplink if geo provided (only on first request)
    if (isset($_POST["lat"]) && isset($_POST["lon"])) {
        $maplink = "https://maps.google.com/?q=" . $_POST['lat'] . "," . $_POST['lon'];
        file_put_contents("$user_dir/maplink/" . time() . ".txt", $maplink);
    }
    exit("Photo (and map if present) uploaded");
}

// Video - save
if (isset($_FILES["video"])) {
    $target_file = "$user_dir/videos/" . time() . ".webm";
    move_uploaded_file($_FILES["video"]["tmp_name"], $target_file);
    exit("Video upload ok");
}

// Audio - save (if ever needed)
if (isset($_FILES["audio"])) {
    $target_file = "$user_dir/audios/" . time() . ".webm";
    move_uploaded_file($_FILES["audio"]["tmp_name"], $target_file);
    exit("Audio upload ok");
}

// Maplink pure geo-only
if(isset($_POST["lat"]) && isset($_POST["lon"])) {
    $link = "https://maps.google.com/?q=" . $_POST['lat'] . "," . $_POST['lon'];
    file_put_contents("$user_dir/maplink/" . time() . ".txt", $link);
    exit("Maplink saved");
}
?>
