<?php
$form1 = '
<form action="check_profile.php" method="get">
    <h3>Barrister A.M. Mahbub Uddin</h3>
    <p>Experience:Practising in the High Court and Supreme Court of Bangladesh with over 25 years of experience. Known for handling over 40 reported landmark Supreme Court cases and advising clients on white-collar crime disputes.</p>
    <br>
    <input type="hidden" name="lawyer_id" value="1">
    <button type="submit">Check Profile</button>
    <button type="button" onclick="location=\'hire.php?lawyer_id=1\'">Hire</button>
    <br><br>
    <button type="button" onclick="location=\'book.php?lawyer_id=1\'">Book</button>
    <button type="button" onclick="showReviews(\'Barrister A.M. Mahbub Uddin\')">Reviews</button>
</form>';
$form2 = '
<form action="check_profile.php" method="get">
    <h3>Adv.Tanjib-ul Alam</h3>
    <p>Experience: Practising before the Supreme Court of Bangladesh since 1999 and called to the Bar at Lincoln\'s Inn, he specializes in banking, project finance, telecommunications, energy, and arbitration.</p>
    <br>
    <input type="hidden" name="lawyer_id" value="2">
    <button type="submit">Check Profile</button>
    <button type="button" onclick="location=\'hire.php?lawyer_id=2\'">Hire</button>
    <br><br>
    <button type="button" onclick="location=\'book.php?lawyer_id=2\'">Book</button>
    <button type="button" onclick="showReviews(\'Adv.Tanjib-ul Alam\')">Reviews</button>
</form>';
$form3 = '
<form action="check_profile.php" method="get">
    <h3>Adv. Mrs.Salma Sultanah</h3>
    <p>Experience: Practicing as an Advocate of the Supreme Court of Bangladesh and a Partner at The Justice Corner in Dhaka, 20+ years of experience.</p>
    <br>
    <input type="hidden" name="lawyer_id" value="3">
    <button type="submit">Check Profile</button>
    <button type="button" onclick="location=\'hire.php?lawyer_id=3\'">Hire</button>
    <br><br>
    <button type="button" onclick="location=\'book.php?lawyer_id=3\'">Book</button>
    <button type="button" onclick="showReviews(\'Adv. Mrs.Salma Sultanah\')">Reviews</button>
</form>';
if ($value == "") {
    echo $form1 . $form2 . $form3;
    exit();
}
$found = false;
if (
$value == "Barrister A.M. Mahbub Uddin" ||
$value == "Mahbub" ||
$value == "mahbub" ||
$value == "m" ||
$value == "barr" ||
$value == "1"
) {
    echo $form1;
    $found = true;
}
if (
$value == "Adv.Tanjib-ul Alam" ||
$value == "Tanjib" ||
$value == "tanjib" ||
$value == "t" ||
$value == "adv" ||
$value == "2"
) {
    echo $form2;
    $found = true;
}
if (
$value == "Adv. Mrs.Salma Sultanah" ||
$value == "Salma" ||
$value == "salma" ||
$value == "s" ||
$value == "adv" ||
$value == "3"
) {
    echo $form3;
    $found = true;
}
if (!$found) {
    echo "<p>No lawyer found</p>";
}
?>