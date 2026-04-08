<!DOCTYPE html>
<html>
<head>
    <title>Test Display</title>
</head>
<body>
    <h1>Scores and Thumbs Up</h1>
    <?php if (!empty($items)): ?>
        <table border="1">
            <thead>
                <tr>
                    <th>Score</th>
                    <th>Thumbs Up</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= esc($item['score']) ?></td>
                        <td><?= esc($item['thumbsUpCount']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No items found.</p>
    <?php endif; ?>
</body>
</html>