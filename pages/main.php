<?php 
    if(isset($_GET['management']))
    {
         $ql = $_GET['management'];
    }
    else
    {
        $ql = " ";
    }
    switch($ql)
    {
      case 'nike':
        include("main/nike.php");
        break;
      case 'nikemale':
        include("main/nikemale.php");
        break;
      case 'nikefemale':
        include("main/nikefemale.php");
        break;
      case 'adidas':
        include("main/adidas.php");
        break;
      case 'puma':
        include("main/puma.php");
        break;
      case 'pumamale':
        include("main/pumamale.php");
        break;
      case 'pumafemale':
        include("main/pumafemale.php");
        break;
      case 'asic':
        include("main/asic.php");
        break;
      case 'sports':
        include("main/sports.php");
        break;
      case 'sale':
        include("main/sale.php");
        break;
      case 'contact':
        include("main/contact.php");
        break;
      case 'blog':
        include("main/blog.php");
        break;
      case 'productdetail':
        include("main/productdetail.php");
        break;
        case 'cart':
          include("main/cart.php");
          break;
        case 'inforoder':
          include("main/inforoder.php");
          break;
        case 'login':
          include("main/login.php");
          break;
        case 'rigister':
          include("main/rigister.php");
          break;
        case 'confirm':
          include("main/confirm.php");
          break;
        case 'search':
          include("main/search.php");
          break;
        default:
        include("main/index.php");
    }
    ?>
