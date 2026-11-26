	<!-- body end -->
	</div>

	<!-- main js -->
	<? foreach (array_merge($sjs, $js) as $i): ?> <script src="<?=fun::asset('js/'.$i.'.js')?>"></script> <? endforeach ?>
	<script src="<?=fun::asset('js/berik.js')?>"></script>
		
</body>
</html>

	<?php include "modal.php"; ?>