<?php
function staffHeader($title, $active, $me)
{
    $name = htmlspecialchars($me["full_name"] ?? "Staff");
    $items = [
        "staff" => "Dashboard",
        "staff_cases" => "Assigned Cases",
        "staff_documents" => "Documents",
        "staff_hearings" => "Hearings",
        "staff_notifications" => "Notifications"
    ];
    echo '<div id="app"><aside><h2>LegalTrack</h2><small>Legal Assistant / Court Staff</small><nav>';
    foreach ($items as $key => $label) {
        $on = ($active == $key) ? ' class="on"' : '';
        echo '<a'.$on.' href="'.$key.'.php">'.$label.'</a>';
    }
    echo '</nav><a href="staff_logout.php" id="logout" style="text-decoration:none">Sign out</a></aside>';
    echo '<main><header><h1>'.htmlspecialchars($title).'</h1><span id="who">Signed in as '.$name.'</span></header>';
}
function staffFooter() { echo '</main></div>'; }
function staffFlash()
{
    if (!empty($_SESSION["flash"])) {
        echo '<div class="panel">'.htmlspecialchars($_SESSION["flash"]).'</div>';
        unset($_SESSION["flash"]);
    }
}
function staffStatusLabel($status)
{
    if ($status == "open") return "Pending";
    if ($status == "in_progress") return "In Progress";
    return "Closed";
}
?>