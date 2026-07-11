<link rel="shortcut icon" href="{{ asset('') }}/favicon.ico" type="image/x-icon">

<link rel="stylesheet" href="{{ url('quickadmin/bootstrap-5.3.3-dist/css') }}/bootstrap.min.css"/>

<!-- https://icons.getbootstrap.com/ -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"/>
<!-- We do not use local bootstrap-icons.css file because cannot fetch the woff2 and woff icons automatically from internet -->
<!-- <link rel="stylesheet" href="{{ url('quickadmin/css') }}/bootstrap-icons.css"/> -->

<link rel="stylesheet" href="{{ asset('quickadmin/css') }}/2.9.2-semantic.min.css"/>
<link rel="stylesheet" href="{{ asset('quickadmin/css') }}/2.0.8-css-dataTables.semanticui.css"/>
<link rel="stylesheet" href="{{ asset('quickadmin/css') }}/3.0.2-css-buttons.semanticui.css"/>

<link rel="stylesheet" href="{{ asset('quickadmin/css') }}/3.0.2-responsive.bootstrap5.css"/>
<!-- <link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.2/css/responsive.bootstrap5.css"/> -->

<!-- <link rel="stylesheet" href="{{ asset('quickadmin/css') }}/suneditor.min.css"/> -->
<!-- <link href="https://cdn.jsdelivr.net/npm/suneditor/dist/css/suneditor.min.css" rel="stylesheet"> -->

<link rel="stylesheet" href="{{ asset('quickadmin/css') }}/tom-select.css"/>
<!-- <link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.css" rel="stylesheet"> -->

<style>
/*----------------------
General styles
-----------------------*/

/*body {
    font-family: "Figtree", sans-serif;
    font-size: 14px; /* sau 16px */
}*/

ul 	{
		list-style: none;
		padding: 0; margin: 0;
	}

a, u {
		text-decoration: none;
		color: #a8a7a7;
	} /*Remove the underline for anchors-links*/

a:hover {
		color: grey;
		/*font-size: 18px;*/
	}

p.small {
		line-height: 1.7px;
	}

#live-clock {
		display: inline-block;
		min-width: 85px; /* ajustează după formatul orei */
		text-align: center;
		font-variant-numeric: tabular-nums;
	}
</style>