<?php
	switch ($_REQUEST['acao']) {
		case 'cadastrar':
			$nome = $_POST['nome_venda'];
			$data        = $_POST['data_venda'];
        	$valor       = $_POST['valor_venda'];
        	$cliente     = $_POST['cliente_id_cliente'];
       		$funcionario = $_POST['funcionario_id_funcionario'];
        	$modelo      = $_POST['modelo_id_modelo'];

        	$sql = "INSERT INTO venda (data_venda, valor_venda, cliente_id_cliente, funcionario_id_funcionario, modelo_id_modelo) VALUES ('{$data}', '{$valor}', {$cliente}, {$funcionario}, {$modelo})";

			$res = $conn->query($sql);

			if ($res == true){
				print "<script>alert('Cadastrou com sucesso');</script>";
				print "<script>location.href='?page=listar-venda';</script>";
			}else{
				print "<script>alert('Não cadastrou');</script>";
				print "<script>location.href='?page=listar-venda';</script>";
			}
			break;

		case 'editar':
			$nome = $_POST['nome_venda'];
			
			$sql = "UPDATE venda SET nome_venda='{$nome}' WHERE id_venda=".$_REQUEST['id_venda'];

			$res = $conn->query($sql);

			if ($res == true){
				print "<script>alert('Editou com sucesso');</script>";
				print "<script>location.href='?page=listar-venda';</script>";
			}else{
				print "<script>alert('Não editou');</script>";
				print "<script>location.href='?page=listar-venda';</script>";
			}
			break;

		case 'excluir':
			
			$sql = "DELETE FROM venda WHERE id_venda=".$_REQUEST['id_venda'];

			$res = $conn->query($sql);

			if ($res == true){
				print "<script>alert('Excluiu com sucesso');</script>";
				print "<script>location.href='?page=listar-venda';</script>";
			}else{
				print "<script>alert('Não excluiu');</script>";
				print "<script>location.href='?page=listar-venda';</script>";
			}
			break;	

	}