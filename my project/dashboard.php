<?php

include 'header.php';

$totalStudents = $conn->query("SELECT COUNT(*) as total FROM students")->fetch(PDO::FETCH_ASSOC)['total'];
$recentStudents = $conn->query("SELECT * FROM students ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>
<main class="dashboard">
    <section class="welcome">
        <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>
        <p>Manage your students efficiently.</p>
    </section>

    <section class="stats">
        <div class="card">
            <h3>Total Students</h3>
            <p><?php echo $totalStudents; ?></p>
        </div>
        <div class="card">
            <h3>Quick Actions</h3>
            <div class="actions">
                <a href="students.php" class="btn">View Students</a>
                <a href="add_student.php" class="btn">Add Student</a>
            </div>
        </div>
    </section>

    <section class="recent">
        <h2>Recently Added Students</h2>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Grade</th>
                    <th>Added On</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($recentStudents as $s): ?>
                    <tr>
                        <td><?= $s['id'] ?></td>
                        <td><?= htmlspecialchars($s['name']) ?></td>
                        <td><?= $s['age'] ?></td>
                        <td><?= htmlspecialchars($s['grade']) ?></td>
                        <td><?= $s['created_at'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </section>
</main>
<?php include 'footer.php'; ?>
