<?php
$locale = get_locale();
// Bogo（翻訳）で言語によって条件分岐させるためのコード
?>
<section id="strength" class="strength">
	<ul class="strength_list">
		<li><a href="<?php echo home_url(); ?>/process/" class="strength_list__item--process"><span><?php if($locale == 'zh_TW'): ?>製造工程<?php elseif($locale == 'en_US'): ?>Manufacturing<?php else: ?>製造工程<?php endif; ?></span></a></li>
		<li><a href="<?php echo home_url(); ?>/aging/" class="strength_list__item--aging"><span><?php if($locale == 'zh_TW'): ?>醃製<?php elseif($locale == 'en_US'): ?>Maturation<?php else: ?>熟 成<?php endif; ?></span></a></li>
		<li><a href="<?php echo home_url(); ?>/clean/" class="strength_list__item--clean"><span><?php if($locale == 'zh_TW'): ?>對清潔度的追求<?php elseif($locale == 'en_US'): ?>Hygiene is our priority<?php else: ?>清潔さの追求<?php endif; ?></span></a></li>
		<li><a href="<?php echo home_url(); ?>/freezing/" class="strength_list__item--freezing"><span><?php if($locale == 'zh_TW'): ?>讓時間停止的冷凍<?php elseif($locale == 'en_US'): ?>Freeze to capture the moment<?php else: ?>時間を止める冷凍<?php endif; ?></span></a></li>
	</ul>
</section>