<?php
/* ===========================================================================
   dev_gallery — a standalone image gallery for services/development.php.
   Separate from partials/portfolio.php on purpose: this feeds the Web
   Development page's own slider, managed independently in the admin, and
   never shares rows with the Website Designing portfolio.
   Loaded by partials/config.php.
   =========================================================================== */

require_once __DIR__ . '/db.php';

/** All rows, in drag order — for the admin. */
function dev_gallery_all(): array
{
    $pdo = db();
    if (!$pdo) {
        return [];
    }
    try {
        return $pdo->query('SELECT * FROM dev_gallery ORDER BY sort_order, id')->fetchAll();
    } catch (PDOException $e) {
        error_log('[dev_gallery] all: ' . $e->getMessage());
        return [];
    }
}

/** Enabled rows, in drag order — feeds the front-end slider. */
function dev_gallery_public(): array
{
    $pdo = db();
    if (!$pdo) {
        return [];
    }
    try {
        return $pdo->query('SELECT * FROM dev_gallery WHERE is_enabled = 1 ORDER BY sort_order, id')->fetchAll();
    } catch (PDOException $e) {
        error_log('[dev_gallery] public: ' . $e->getMessage());
        return [];
    }
}

function dev_gallery_find(int $id): ?array
{
    $pdo = db();
    if (!$pdo || $id <= 0) {
        return null;
    }
    try {
        $st = $pdo->prepare('SELECT * FROM dev_gallery WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    } catch (PDOException $e) {
        error_log('[dev_gallery] find: ' . $e->getMessage());
        return null;
    }
}

function dev_gallery_create(array $d): int|false
{
    $pdo = db();
    if (!$pdo) {
        return false;
    }
    try {
        $next = (int) $pdo->query('SELECT COALESCE(MAX(sort_order), -1) + 1 FROM dev_gallery')->fetchColumn();
        $st = $pdo->prepare(
            'INSERT INTO dev_gallery (title, image_path, image_alt, project_url, client_name, is_enabled, sort_order)
             VALUES (:title, :image_path, :image_alt, :project_url, :client_name, :is_enabled, :sort_order)'
        );
        $st->execute([
            ':title'       => $d['title'],
            ':image_path'  => $d['image_path'] ?? '',
            ':image_alt'   => $d['image_alt'] ?? '',
            ':project_url' => $d['project_url'] ?? '',
            ':client_name' => $d['client_name'] ?? '',
            ':is_enabled'  => !empty($d['is_enabled']) ? 1 : 0,
            ':sort_order'  => $next,
        ]);
        return (int) $pdo->lastInsertId();
    } catch (PDOException $e) {
        error_log('[dev_gallery] create: ' . $e->getMessage());
        return false;
    }
}

function dev_gallery_update(int $id, array $d): bool
{
    $pdo = db();
    if (!$pdo || $id <= 0) {
        return false;
    }
    try {
        $st = $pdo->prepare(
            'UPDATE dev_gallery SET title = :title, image_path = :image_path, image_alt = :image_alt,
                    project_url = :project_url, client_name = :client_name, is_enabled = :is_enabled
             WHERE id = :id'
        );
        return $st->execute([
            ':title'       => $d['title'],
            ':image_path'  => $d['image_path'] ?? '',
            ':image_alt'   => $d['image_alt'] ?? '',
            ':project_url' => $d['project_url'] ?? '',
            ':client_name' => $d['client_name'] ?? '',
            ':is_enabled'  => !empty($d['is_enabled']) ? 1 : 0,
            ':id'          => $id,
        ]);
    } catch (PDOException $e) {
        error_log('[dev_gallery] update: ' . $e->getMessage());
        return false;
    }
}

function dev_gallery_delete(int $id): bool
{
    $pdo = db();
    if (!$pdo || $id <= 0) {
        return false;
    }
    $row = dev_gallery_find($id);
    try {
        $ok = $pdo->prepare('DELETE FROM dev_gallery WHERE id = ?')->execute([$id]);
        if ($ok && $row) {
            hero_media_unlink_upload($row['image_path'] ?? ''); // only removes files inside /assets/uploads/
        }
        return (bool) $ok;
    } catch (PDOException $e) {
        error_log('[dev_gallery] delete: ' . $e->getMessage());
        return false;
    }
}

function dev_gallery_set_enabled(int $id, bool $on): bool
{
    $pdo = db();
    if (!$pdo || $id <= 0) {
        return false;
    }
    try {
        return $pdo->prepare('UPDATE dev_gallery SET is_enabled = ? WHERE id = ?')->execute([$on ? 1 : 0, $id]);
    } catch (PDOException $e) {
        error_log('[dev_gallery] flag: ' . $e->getMessage());
        return false;
    }
}

/** Apply a new order: sort_order becomes the position in $ids. */
function dev_gallery_reorder(array $ids): bool
{
    $pdo = db();
    if (!$pdo) {
        return false;
    }
    try {
        $pdo->beginTransaction();
        $st = $pdo->prepare('UPDATE dev_gallery SET sort_order = ? WHERE id = ?');
        foreach (array_values($ids) as $pos => $id) {
            $st->execute([$pos, (int) $id]);
        }
        $pdo->commit();
        return true;
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('[dev_gallery] reorder: ' . $e->getMessage());
        return false;
    }
}
