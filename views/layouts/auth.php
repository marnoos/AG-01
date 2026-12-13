<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#f4f7fb">
	<title><?= e($title ?? 'CBT Sekolah') ?></title>
	<link rel="stylesheet" href="<?= e(asset_url('css/auth.css')) ?>">
</head>
<body>
	<?= $content ?>
	<script src="<?= e(asset_url('js/auth.js')) ?>"></script>
</body>
</html>
