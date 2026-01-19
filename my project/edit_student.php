<?php

include 'header.php';

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM students WHERE id=:id");
$stmt->execute(['id'=>$id]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$student){
    header('Location: students.php'); exit;
}

$message = '';
if(isset($_POST['update'])){
    $name = trim($_POST['name']);
    $age = (int)$_POST['age'];
    $grade = trim($_POST['grade']);

    if($name && $age && $grade){
        $stmt = $conn->prepare("UPDATE students SET name=:name, age=:age, grade=:grade WHERE id=:id");
        $stmt->execute(['name'=>$name, 'age'=>$age, 'grade'=>$grade, 'id'=>$id]);
        header('Location: students.php'); exit;
    } else {
        $message = "All fields are required!";
    }
}
?>
<main class="edit-student">
    <h2>Edit Student</h2>
    <?php if($message) echo "<p class='error'>$message</p>"; ?>
    <form method="POST">
        <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>
        <input type="number" name="age" value="<?= $student['age'] ?>" required>
        <input type="text" name="grade" value="<?= htmlspecialchars($student['grade']) ?>" required>
        <button type="submit" name="update">Update Student</button>
    </form>
</main>
<?php include 'footer.php'; ?>
