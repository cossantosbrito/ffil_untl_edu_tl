<!-- Modal -->
<div class="modal fade" id="deleteModal<?php echo $r[id]; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
	<div class="modal-content">
	  <div class="modal-header bg-danger">
		<h5 class="modal-title" id="exampleModalLabel" style="color:white;">Tem certeza que quer deletar esta imagem?</h5>
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
		  <span aria-hidden="true">&times;</span>
		</button>
	  </div>
	  <div class="modal-body">
	  	<?php echo "<img src='../media/$r[file_path]/_$r[file]' class='img-rounded mb-1' width='100%' alt='$r[description]'><br/>";
	  		echo "$r[description]";
	  	?>
	  </div>
	  <div class="modal-footer">
		<a class="btn btn-secondary" data-dismiss="modal"><i class="fa fa-close"></i> N&#227;o</a>
		<?php 
			echo "<a class='btn btn-danger' href='$control?module=news&act=imagedelete&newshashed=$hashed&hashed=$r[hashed]'>Sim <i class='fa fa-check'></i></a>";
		?>
	  </div>
	</div>
  </div>
</div>