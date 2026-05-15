<?php 

use \Hcode\Model\User;
use \App\Core\Csrf;

function formatPrice($vlprice)
{

	if (!$vlprice > 0) $vlprice = 0;

	return number_format($vlprice, 2, ",", ".");

}

function formatDate($date)
{

	return date('d/m/Y', strtotime($date));

}

function checkLogin($inadmin = true)
{

	return User::checkLogin($inadmin);

}

function getUserName()
{

	$user = User::getFromSession();

	return $user->getperson();

}

function csrfField()
{
	return Csrf::field();
}

function jsonEncode($value)
{
	return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}

function appUrl($path)
{
	$documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
	$projectRoot = realpath(__DIR__) ?: '';

	$documentRoot = str_replace('\\', '/', $documentRoot);
	$projectRoot = str_replace('\\', '/', $projectRoot);

	$base = '';
	if ($documentRoot !== '' && strpos($projectRoot, $documentRoot) === 0) {
		$base = substr($projectRoot, strlen($documentRoot));
	}

	return rtrim($base, '/') . '/' . ltrim($path, '/');
}

 ?>
