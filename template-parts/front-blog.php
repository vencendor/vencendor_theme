<li >
    <meta itemscope="" itemprop="mainEntityOfPage" itemtype="https://schema.org/WebPage" itemid="<?php the_permalink() ?>">
    <meta itemprop="dateModified" content="<?php echo  get_the_date( 'l F j, Y' ); ?>">
    <meta itemprop="name" content="<?php the_title(); ?>">

	<div class="blogfimg" itemprop="image" itemscope="" itemtype="https://schema.org/ImageObject">
		<a href="/blog/novye-vorishki-forzik-ru-studiya-dizajna-i-razrabotki/"><img src="<?php echo catch_that_image() ?>" /></a>
    </div>
    <div class="infobl">
		<div class="time"><span class="livicon shadowed" data-name="calendar" data-hc="#fff" data-s="16" data-color="#fff" data-onparent="true"  style="width: 16px; height: 16px;"></span><time datetime="2016-08-30T22:15:41+00:00" itemprop="datePublished"><?php echo  get_the_date( 'l F j, Y' ); ?></time></div>
		<div class="catsee"><span class="livicon shadowed" data-name="eye-open" data-hc="#fff" data-s="16" data-color="#fff" data-onparent="true"  style="width: 16px; height: 16px;"></span>223</div>
		<div class="commentvk">
			<span class="livicon shadowed" data-name="comments" data-hc="#fff" data-s="16" data-color="#fff" data-onparent="true"  style="width: 16px; height: 16px;"></span>
				<div id="vk_count182">0</div>
		</div>
		<div class="likes"> <a href="#" onclick="doAction('182', 'like');return false;"><span class="livicon shadowed" data-name="heart" data-hc="#fff" data-s="17" data-color="#FFF" data-onparent="true"  style="width: 17px; height: 17px;"></span><span class="likescount" id="182_likes">1</span></a></div>

	</div>
	<div class="blogfname" itemprop="headline">
		<span class="publisher"><a href="<?php the_permalink() ?>" itemprop="url"><?php the_title(); ?></a></span>
	</div>
	<div class="blogftext" itemprop="description">
		<?php the_excerpt(); ?>               
	</div>
	<span itemprop="author" itemscope="" itemtype="http://schema.org/Person" style="display:none">
		<span itemprop="name">Vencendor</span>
	</span>
	<div class="getmore"><a href="<?php the_permalink() ?>" itemprop="url">Показать больше</a></div>
</li>