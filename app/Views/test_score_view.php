<!DOCTYPE html>
<html>
<head>
    <title>Test Scores</title>
</head>
<body>
    <h1>Scores</h1>
    <?php if (!empty($scores)): ?>
        <ul>
            <?php foreach ($scores as $score): ?>
                <li><?= esc($score['score']) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>No scores found.</p>
    <?php endif; ?>
</body>
</html>