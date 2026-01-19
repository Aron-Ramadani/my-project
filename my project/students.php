<?php

include 'header.php';

$students = $conn->query("SELECT * FROM students ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<main class="students-list">
    <h2>All Students</h2>
    <a href="add_student.php" class="btn">Add New Student</a>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Age</th>
                <th>Grade</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($students as $s): ?>
                <tr>
                    <td><?= $s['id'] ?></td>
                    <td><?= htmlspecialchars($s['name']) ?></td>
                    <td><?= $s['age'] ?></td>
                    <td><?= htmlspecialchars($s['grade']) ?></td>
                    <td>
                        <a href="edit_student.php?id=<?= $s['id'] ?>">Edit</a> |
                        <a href="delete_student.php?id=<?= $s['id'] ?>" onclick="return confirm('Delete this student?')">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</main>
<?php include 'footer.php'; ?>
