<?php

use \Hcode\PageAdmin;
use \Hcode\Model\Colaboradores;
use Hcode\Model\Passageiros;
use Hcode\Model\Orcamentos;

$app->get("/admin/empresa", function () {

	Colaboradores::verifyLogin();

	$lista_contato_empresa = Colaboradores::lista_contato();
	$lista_passageiros = Passageiros::lista_passageiros();
	$lista_destinos = Orcamentos::lista_orçamentos();
	
	$page = new PageAdmin();

	$page->setTpl("empresa", array(
		"lista_contato_empresa" => $lista_contato_empresa,
		"lista_passageiros" => $lista_passageiros,
		"lista_destinos" => $lista_destinos,
		"msgError" => Colaboradores::getError(),
		"msgSuccess" => Colaboradores::getSuccess()
	));
});

$app->get("/admin/empresa/create", function () {

	Colaboradores::verifyLogin();

	$page = new PageAdmin();

	$page->setTpl("empresa-create");
});

$app->post("/admin/empresa/create", function () {

	Colaboradores::verifyLogin();

	$empresa = new Colaboradores();

	$empresa->setData($_POST);

	$empresa->salvar_contato_empresa();

	header("Location: /admin/empresa");
	exit;
});