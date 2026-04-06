<!doctype html>
<html>
	<head>
        <meta content="IE=11.0000" http-equiv="X-UA-Compatible">
        <meta charset="utf-8">
	    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
		
		<title><?=$site_name?></title>

		<link rel="shortcut icon" type="image/png" href="/favicon.ico"/>
        <link rel="stylesheet" href="/assets/css/lib/jquery-ui.css">
        <link rel="stylesheet" href="/assets/css/lib/all.css">

        <link rel="stylesheet" href="/assets/css/menu.css">
        <link rel="stylesheet" href="/assets/css/main.css">
        <link rel="stylesheet" href="/assets/css/button1.css">
        <link rel="stylesheet" href="/assets/css/button2.css">
        <link rel="stylesheet" href="/assets/css/simplePagination.css">        

        <link rel="stylesheet" href="/assets/css/layer.css">

        <!-- JQuery 1.12.4--> 
	    <script src="/assets/js/lib/jquery-1.12.4.min.js"></script>
        <script src="/assets/js/lib/jquery-ui-1.12.1.min.js"></script>	
        <script src="/assets/js/lib/fontawesome.js"></script>
        <script src="/assets/js/window.js"></script>
        <?php if($_ENV['CI_ENVIRONMENT'] == ENV_PRODUCTION) :?>
            <script src="/assets/js/util.js?v=3.1"></script>
        <?php else : ?>
            <script src="/assets/js/util.js?v=<?=time()?>"></script>
        <?php endif ?>
    </head>

    <body style="margin:0px; padding:0px; background-color:#f5f5f5;">