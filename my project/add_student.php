<?php

include 'header.php';

$message = '';
if(isset($_POST['add'])){
    $name = trim($_POST['name']);
    $age = (int)$_POST['age'];
    $grade = trim($_POST['grade']);

    if($name && $age && $grade){
        $stmt = $conn->prepare("INSERT INTO students (name, age, grade) VALUES (:name, :age, :grade)");
        $stmt->execute(['name'=>$name, 'age'=>$age, 'grade'=>$grade]);
        header('Location: students.php'); exit;
    } else {
        $message = "All fields are required!";
    }
}
?>
<main class="add-student">
    <h2>Add Student</h2>
    <?php if($message) echo "<p class='error'>$message</p>"; ?>
    <form method="POST">
        <input type="text" name="name" placeholder="Student Name" required>
        <input type="number" name="age" placeholder="Age" required>
        <input type="text" name="grade" placeholder="Grade" required>
        <button type="submit" name="add">Add Student</button>
    </form>
</main>
<?php include 'footer.php'; ?>
