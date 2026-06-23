<?php
include('includes/header.php');

if(file_exists(VIEWPATH.$page_view.'.php')){
	include($page_view.'.php');
}else{
	echo "<h1>Page Not Found ($page_view)</h1>";
}
include('includes/footer.php');