<?php
require "db.php";

$search   = $_GET["search"] ?? "";
$category = $_GET["category"] ?? "";
$page     = max(1, intval($_GET["page"] ?? 1));
$first    = array_key_first($fields);

$where = "WHERE 1=1";
$params = [];
if ($search != "") {
    $where .= " AND $first LIKE ?";
    $params[] = "%$search%";
}
if ($category != "") {f
    $where .= " AND category = ?";
    $params[] = $category;
}

$stmt = $conn->prepare("SELECT COUNT(*) FROM $table $where");
$stmt->execute($params);
$pages = ceil($stmt->fetchColumn() / $perPage);

$offset = ($page - 1) * $perPage;
$stmt = $conn->prepare("SELECT * FROM $table $where ORDER BY id DESC LIMIT $perPage OFFSET $offset");
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$query = "&search=" . urlencode($search) . "&category=" . urlencode($category);
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= $title ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1><?= $title ?></h1>
    <a href="add.php">Add new</a>

    <form method="get" class="filter">
        <input type="text" name="search" placeholder="Search" value="<?= htmlspecialchars($search) ?>">
        <select name="category">
            <option value="">All</option>
            <?php foreach ($categories as $c): ?>
                <option <?= $c == $category ? "selected" : "" ?>><?= $c ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Search</button>
    </form>

    <table>
        <tr>
            <?php foreach ($fields as $col => $type): ?>
                <th><?= ucfirst($col) ?></th>
            <?php endforeach; ?>
            <th>Category</th>
            <th>Action</th>
        </tr>
        <?php foreach ($rows as $row): ?>
            <tr>
                <?php foreach ($fields as $col => $type): ?>
                    <td><?= htmlspecialchars($row[$col]) ?></td>
                <?php endforeach; ?>
                <td><?= htmlspecialchars($row["category"]) ?></td>
                <td>
                    <a href="edit.php?id=<?= $row["id"] ?>">Edit</a>
                    <a href="delete.php?id=<?= $row["id"] ?>" onclick="return confirm('Delete this record?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <?php if (!$rows): ?><p>No records found</p><?php endif; ?>

    <div class="pages">
        <?php if ($page > 1): ?>
            <a href="?page=<?= $page - 1 . $query ?>">Previous</a>
        <?php endif; ?>
        <?php for ($i = 1; $i <= $pages; $i++): ?>
            <a class="<?= $i == $page ? "active" : "" ?>" href="?page=<?= $i . $query ?>"><?= $i ?></a>
        <?php endfor; ?>
        <?php if ($page < $pages): ?>
            <a href="?page=<?= $page + 1 . $query ?>">Next</a>
        <?php endif; ?>
    </div>
</body>
</html>
