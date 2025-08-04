<?php
$base = "files/";
$users = is_dir($base) ? array_filter(scandir($base), function($dir) {
    return $dir[0] != '.' && is_dir("files/$dir");
}) : [];

// Handle Delete (any file)
if(isset($_POST['delete']) && file_exists($_POST['delete'])) {
    unlink($_POST['delete']);
    header("Refresh:0");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Control Panel — Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { background: #ecf2f7; color: #232323; font-family: 'Segoe UI', Arial, sans-serif; margin:0; padding:0;}
    .header { background: #3b6fb6; color:#fff; padding: 16px 0; text-align:center; font-size:2rem; }
    .wrapper { max-width:1080px; margin:32px auto; padding:10px;}
    .user-card { background: #fff; border-radius:10px; box-shadow:0 1px 8px #0002;
      padding:24px; margin-bottom:28px; display:flex; flex-wrap:wrap; gap:30px; align-items:flex-start;}
    .section {flex:1 1 220px;}
    .sect-title {color:#528cc9; font-weight:bold; font-size:1.03rem;}
    .filelist img, .filelist video, .filelist audio { margin:6px 4px 14px 0; border-radius:5px; box-shadow:0 1px 4px #0001;}
    .fileops { display:inline-block; margin-left:8px;}
    button, .btn {
      border-radius:5px; padding:6px 14px; margin:3px 3px 0 0;
      background: #3b6fb6; color:#fff; cursor:pointer; font-weight:bold;
    }
    .danger { background: #e04a3f;}
    input[readonly] { background:#f3f5f9; color:#606060; border:1px solid #d3dae4; border-radius:4px; padding:3px 8px; }
    @media (max-width:700px) {.user-card { flex-direction:column; padding:12px;} .section {padding:0; min-width:120px;}}
  </style>
</head>
<body>
<div class="header">📟 Control Panel — Smart Admin Dashboard</div>
<div class="wrapper">
  <?php if(!$users): ?>
      <div class="user-card"><i>No users yet.</i></div>
  <?php endif; ?>
  <?php foreach($users as $ip): ?>
    <div class="user-card">
      <div class="section">
        <div class="sect-title">👤 User</div>
        <b>IP:</b> <input value="<?=htmlspecialchars($ip)?>" readonly><br>
        <?php
          $mapf = glob("$base/$ip/maplink/*.txt");
          $mapurl = count($mapf)? trim(file_get_contents($mapf[count($mapf)-1])): "";
        ?>
        <b>🌍 Map link:</b>
        <input value="<?=$mapurl?>" readonly>
        <?php
          foreach($mapf as $m)
            echo '<div class="filelist"><a class="btn" href="'.htmlspecialchars(trim(file_get_contents($m))).'" target="_blank">Open Map</a>
              <form class="fileops" method="post" style="display:inline;" onsubmit="return confirm(\'Delete this link?\');">
                <input type="hidden" name="delete" value="'.$m.'">
                <button type="submit" class="danger">Delete</button>
              </form></div>';
        ?>
      </div>
      <div class="section">
        <div class="sect-title">📷 Photos</div>
        <div class="filelist">
        <?php
          $photos = glob("$base/$ip/photos/*.jpg");
          foreach($photos as $p) {
            echo '<div style="display:inline-block;text-align:center;">
              <img src="'.$p.'" width=90><br>
              <a class="btn" href="'.$p.'" download>Download</a>
              <form class="fileops" method="post" style="display:inline;" onsubmit="return confirm(\'Delete this file?\');">
                <input type="hidden" name="delete" value="'.$p.'">
                <button type="submit" class="danger">Delete</button>
              </form></div>';
          }
          if(empty($photos)) echo "<i style='color:#888;'>None</i>";
        ?>
        </div>
      </div>
      <div class="section">
        <div class="sect-title">🎥 Videos</div>
        <div class="filelist">
        <?php
          $videos = glob("$base/$ip/videos/*.webm");
          foreach($videos as $v) {
            echo '<div style="display:inline-block;text-align:center;">
              <video src="'.$v.'" controls width=140></video><br>
              <a class="btn" href="'.$v.'" download>Download</a>
              <form class="fileops" method="post" style="display:inline;" onsubmit="return confirm(\'Delete this file?\');">
                <input type="hidden" name="delete" value="'.$v.'">
                <button type="submit" class="danger">Delete</button>
              </form></div>';
          }
          if(empty($videos)) echo "<i style='color:#888;'>None</i>";
        ?>
        </div>
      </div>
      <div class="section">
        <div class="sect-title">🎤 Audios</div>
        <div class="filelist">
        <?php
          $audios = glob("$base/$ip/audios/*.webm");
          foreach($audios as $a) {
            echo '<div style="display:inline-block;text-align:center;">
              <audio src="'.$a.'" controls></audio><br>
              <a class="btn" href="'.$a.'" download>Download</a>
              <form class="fileops" method="post" style="display:inline;" onsubmit="return confirm(\'Delete this file?\');">
                <input type="hidden" name="delete" value="'.$a.'">
                <button type="submit" class="danger">Delete</button>
              </form></div>';
          }
          if(empty($audios)) echo "<i style='color:#888;'>None</i>";
        ?>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  <div style="text-align:center;"><button onclick="window.location.reload()" class="btn">🔄 Refresh Panel</button></div>
</div>
</body>
</html>
