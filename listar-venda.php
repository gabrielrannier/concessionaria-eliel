'<h1>Listar Venda</h1>
<?php
	$sql = "SELECT * FROM venda";

	$res = $conn->query($sql);

	$qtd = $res->num_rows;

	if($qtd > 0){
		print "<p>Encontrou <b>$qtd</b> resultado(s)</p>";
		print "<table class='table table-bordered table-striped table-hover'>";
		print "<tr>";
		print "<th>id_venda</th>";
		print "<th>data_venda</th>";
		print "<th>valor_venda</th>";
		print "<th>cliente_id_cliente</th>";
		print "<th>funcionario_id_funcionario</th>";
		print "<th>modelo_id_modelo</th>";
		print "</tr>";
		while ( $row = $res->fetch_object() ) {
			print "<tr>";
			print "<td>".$row->id_venda."</td>";
			print "<td>".$row->data_venda."</td>";
			print "<td>".$row->valor_venda."</td>";
			print "<td>".$row->cliente_id_cliente."</td>";
			print "<td>".$row->funcionario_id_funcionario."</td>";
			print "<td>".$row->modelo_id_modelo ."</td>";
			print "<td>
					<button class='btn btn-success' onclick=\"location.href='?page=editar-venda&id_venda={$row->id_venda}';\">
					Editar</button>

					<button class='btn btn-danger' onclick=\"if(confirm('Tem certeza que deseja excluir?')){location.href='?page=salvar-venda&acao=excluir&id_venda={$row->id_venda}';}else{false;}\">Excluir</button>
					</tr>";
				print"</tr>";

		}
		print"</table>";
	}else{
		print"<p>Não encontrou resultado</p>";
	}
	