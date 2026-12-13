<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="theme-color" content="#f5f7fb">
	<title><?= e($pageTitle ?? 'Pengerjaan Soal — CBT') ?></title>
	<link rel="stylesheet" href="<?= e(asset_url('css/exam.css')) ?>">
</head>
<body>
	<?= $content ?>
	<script src="<?= e(asset_url('js/student-exam.js')) ?>"></script>
</body>
</html>
