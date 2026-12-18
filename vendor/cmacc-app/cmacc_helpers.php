<?php
require_once(LIB_PATH . '/run_perl.php');
error_reporting(E_ALL);
$path = ROOT . '/Doc/';
ini_set("allow_url_include", true);

$Text_Edit_Window_Size = 'cols=120 rows=30' ;

if (!isset($_REQUEST[VIEW])) {
    $_REQUEST[VIEW] = "landing";
}

if (!isset($_REQUEST[KEYNAME])) {
    $_REQUEST[KEYNAME] = "r00t";
}

if (isset($_REQUEST[FILENAME])) {
    $dir = $_REQUEST[FILENAME];
    $dir = preg_replace('~[^\w/.,_-]~u', '_', $dir);
    $dir = str_replace('..', '', $dir);
} else {
    $dir = './';
}

//let each view have access to the file path and name

        $rootdir = pathinfo($dir);
        $filenameX = basename($dir);
        $lib_path = LIB_PATH;
        $viewName = $_REQUEST[VIEW] ;
        $keyName = $_REQUEST[KEYNAME] ;
        $openForm = $_REQUEST['open'] ?? '' ;
//Make key default of "Model.Root"
        

switch ($_REQUEST[VIEW]) {

    case 'c':
    case 'cicero':
        include('./vendor/cmacc-app/view/cicero.php');
        break;

    case 'd':
    case 'doc':
        include('./vendor/cmacc-app/view/doc.php');
        break;

    case 'l':
    case 'list':
        include('./vendor/cmacc-app/view/list.php');
        break;

    case 'landing':
        include($_REQUEST[VIEW] . '.php');
        break;

    case 'm':
    case 'missing':
        include('./vendor/cmacc-app/view/missing.php');
        break;

    case 'o':
    case 'openedit':
            include('./vendor/cmacc-app/view/openedit.php');
            break;
            
    case 'p':
    case 'print':
        include('./vendor/cmacc-app/view/print.php');
        break;
    
    case 't':    
    case 'trace':
        include('./vendor/cmacc-app/view/trace.php');
        break;

    case 'v':
    case 'visual':
        include('./vendor/cmacc-app/view/visual.php');
        break;

    case 'x':
    case 'xray':
        include('./vendor/cmacc-app/view/xray.php');
        break;
    
    case 's':
    case 'source':

        if (isset($_REQUEST['submit']) && getenv('CMACC_ALLOW_WEB_SAVE') === '1') {  # off by default: no login protects this

            $file_name = $path . $dir;

            if (file_exists($file_name)) {

                if (is_writeable($file_name)) {
                    $fp = fopen($file_name, "w");
                    $data = $_REQUEST['newcontent'];
                    $data = preg_replace('/\r\n/', "\n", $data);
                    $data = trim($data);
                    fwrite($fp, $data);
                    fclose($fp);
                } else {
                    print '<span style="color: red">ERROR: File ' . $dir . ' is not write able.</style>';
                }
            } else {
                print '<span style="color: red">ERROR: File ' . $dir . ' does not exists.</style>';
            }
        }

        $content = file_get_contents($path . $dir, FILE_USE_INCLUDE_PATH);
        $contents = explode("\n", $content);

        //source.php includes the formatting for the table that displays the components of a document
        include("./vendor/cmacc-app/view/source.php");

        break;

   case 'j':
    case 'json':

        if (isset($_REQUEST['submit']) && getenv('CMACC_ALLOW_WEB_SAVE') === '1') {  # off by default: no login protects this

            $file_name = $path . $dir;

            if (file_exists($file_name)) {

                if (is_writeable($file_name)) {
                    $fp = fopen($file_name, "w");
                    $data = $_REQUEST['newcontent'];
                    $data = preg_replace('/\r\n/', "\n", $data);
                    $data = trim($data);
                    fwrite($fp, $data);
                    fclose($fp);
                } else {
                    print '<span style="color: red">ERROR: File ' . $dir . ' is not write able.</style>';
                }
            } else {
                print '<span style="color: red">ERROR: File ' . $dir . ' does not exists.</style>';
            }
        }

        $content = file_get_contents($path . $dir, FILE_USE_INCLUDE_PATH);
        $contents = explode("\n", $content);
        $rootdir = pathinfo($dir);
        $filenameX = basename($dir);

        //source.php includes the formatting for the table that displays the components of a document
        include("./vendor/cmacc-app/view/json.php");

        break;

 
    default:
        echo "<h1>That is not a valid 'view'. Try 'v=s' or 'v=l' etc.</h1><br>"  ;
       include('./vendor/cmacc-app/view/source.php');
        break;
}