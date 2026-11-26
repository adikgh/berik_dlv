<? if ($site_set['menu']): ?>
<? // Доставка (курьер). Раздача мәзірі — админ сайтында (adm block/menu.php, $dist) ?>
   <div class="pmenu">
		<div class="pmenu_c">
			<span class="pmenu_sl"></span>
			<? if ($super == 6): ?>
				<a class="pmenu_i txt_c <?=($menu_name=='new'?'pmenu_i_act':'')?>" href="/orders/?sort=new">
					<i class="far fa-list-ol"></i>
					<span><?=t::w('New', 'Жаңа')?></span>
				</a>
				<a class="pmenu_i <?=($menu_name=='history'?'pmenu_i_act':'')?>" href="/orders/?sort=history">
					<i class="far fa-clipboard-list-check"></i>
					<span><?=t::w('Delivered', 'Тапсырылған')?></span>
				</a>
			<? endif ?>

			<a class="pmenu_i <?=($menu_name=='acc'?'pmenu_i_act':'')?>" href="/acc/">
				<i class="far fa-th-large"></i>
				<span><?=t::w('More menu', 'Тағы')?></span>
			</a>
		</div>
   </div>
<? endif ?>