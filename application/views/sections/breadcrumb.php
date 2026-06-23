<?php
$current_uri = uri_string();
if(!empty($current_uri)){
?>
<div class="breadcrumb">
    <div class="container">
        <ul>
            <li>
                <a href="<?= base_url()?>" aria-label="home">Home</a>
            </li>
            <?php 
            if(!empty($bread_crumbs)){
            foreach(array_reverse(array_column($bread_crumbs, null, 'Type')) as $bcrubmb){ 
                if($bcrubmb->link == ($page->link ?? $page->model ?? $current_uri)){ continue ;}
                ?>
            <li>
                <a href="<?= base_url($bcrubmb->link)?>" aria-label="<?= $bcrubmb->link ?>"><?= $bcrubmb->Category ?></a>
            </li>
            <?php } } ?>
            <li>
                <span><?= $page->name ?? $page->Category ?? ucwords(strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', ' ', $current_uri)))); ?></span>
            </li>
        </ul>
    </div>
</div>
<?php } ?>