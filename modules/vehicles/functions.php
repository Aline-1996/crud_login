<?php 
require_once __DIR__ . '/../../init.php';

$vehicles = null;
$vehicle = null;
$customers = null;

/* Carregar lista de clientes para select */
function loadCustomers() {
    global $customers;
    $customers = find_all('customers');
}

/* Cadastro de Veículos */
function add() {
    if (!empty($_POST['vehicle'])) {
        $vehicle = $_POST['vehicle'];

        // Garantir que plate seja maiúscula
        if (isset($vehicle['plate'])) {
            $vehicle['plate'] = strtoupper($vehicle['plate']);
        }

        // Processar upload de foto (se enviado)
        $uploaded = processPhotoUpload('photo');
        if ($uploaded !== null && $uploaded !== false) {
            $vehicle['photo'] = $uploaded;
        }

        save('vehicles', $vehicle);
        header('location: index.php');
        exit;
    }
}

/* Listagem simples */
function index() {
    global $vehicles;
    $vehicles = find_all('vehicles');
}

/* Visualizar */
function view($id = null) {
    global $vehicle;
    $vehicle = find('vehicles', $id);
}

/* Editar */
function edit() {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        if (isset($_POST['vehicle'])) {
            $vehicle = $_POST['vehicle'];

            // Processar upload de nova foto (se houver)
            $uploaded = processPhotoUpload('photo');
            if ($uploaded !== null && $uploaded !== false) {
                // excluir foto anterior
                $old = find('vehicles', $id);
                if ($old && !empty($old['photo'])) {
                    deletePhoto($old['photo']);
                }
                $vehicle['photo'] = $uploaded;
            }

            update('vehicles', $id, $vehicle);
            header('location: index.php');
            exit;
        } else {
            global $vehicle;
            $vehicle = find('vehicles', $id);
        }
    } else {
        header('location: index.php');
    }
}

/* Deletar */
function delete($id = null) {
    // Antes de remover, apagar a foto associada, se houver
    $v = find('vehicles', $id);
    if ($v && !empty($v['photo'])) {
        deletePhoto($v['photo']);
    }

    remove('vehicles', $id);
    header('location: index.php');
    exit;
}


/**
 * Processa upload de imagem, valida e move para `public/uploads/`.
 * Retorna o nome do arquivo salvo em caso de sucesso, null se nenhum arquivo enviado,
 * ou false em caso de erro (mensagem em 
 * $_SESSION['messages']).
 */
function processPhotoUpload($inputName = 'photo') {
    if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null; // nenhum arquivo enviado
    }

    $file = $_FILES[$inputName];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['messages'] = 'Erro no upload da imagem.';
        $_SESSION['type'] = 'danger';
        return false;
    }

    // Limite 5MB
    $maxSize = 5 * 1024 * 1024;
    if ($file['size'] > $maxSize) {
        $_SESSION['messages'] = 'Imagem muito grande. Máx 5MB.';
        $_SESSION['type'] = 'danger';
        return false;
    }

    // Validar MIME
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowed = [
        'image/jpeg' => '.jpg',
        'image/png' => '.png',
        'image/gif' => '.gif',
        'image/webp' => '.webp'
    ];

    if (!array_key_exists($mime, $allowed)) {
        $_SESSION['messages'] = 'Tipo de imagem não permitido.';
        $_SESSION['type'] = 'danger';
        return false;
    }

    $ext = $allowed[$mime];
    $originalName = basename($file['name']);
    $filename = uniqid('vehicle_') . $ext;

    // Garantir que a pasta UPLOADS_PATH exista
    $destDir = defined('UPLOADS_PATH') ? UPLOADS_PATH : __DIR__ . '/../../public/uploads/';
    if (!is_dir($destDir)) {
        if (!mkdir($destDir, 0755, true)) {
            $_SESSION['messages'] = 'Não foi possível criar pasta de uploads.';
            $_SESSION['type'] = 'danger';
            logUpload(["status" => "error", "reason" => "mkdir_failed", "original" => $originalName]);
            return false;
        }
    }

    $destPath = rtrim($destDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;

    // Redimensionar/otimizar usando GD quando possível
    $maxWidth = 1200; // px
    $qualityJpeg = 85; // 0-100

    $saved = false;
    if (function_exists('getimagesize') && function_exists('imagecreatetruecolor')) {
        list($width, $height) = getimagesize($file['tmp_name']);
        $ratio = $width / $height;
        if ($width > $maxWidth) {
            $newWidth = $maxWidth;
            $newHeight = intval($newWidth / $ratio);
        } else {
            $newWidth = $width;
            $newHeight = $height;
        }

        switch ($mime) {
            case 'image/jpeg':
                $srcImg = imagecreatefromjpeg($file['tmp_name']);
                break;
            case 'image/png':
                $srcImg = imagecreatefrompng($file['tmp_name']);
                break;
            case 'image/gif':
                $srcImg = imagecreatefromgif($file['tmp_name']);
                break;
            case 'image/webp':
                if (function_exists('imagecreatefromwebp')) {
                    $srcImg = imagecreatefromwebp($file['tmp_name']);
                } else {
                    $srcImg = false;
                }
                break;
            default:
                $srcImg = false;
        }

        if ($srcImg !== false) {
            $dstImg = imagecreatetruecolor($newWidth, $newHeight);
            // preservar transparência para PNG/GIF
            if (in_array($mime, ['image/png', 'image/gif'])) {
                imagecolortransparent($dstImg, imagecolorallocatealpha($dstImg, 0, 0, 0, 127));
                imagealphablending($dstImg, false);
                imagesavealpha($dstImg, true);
            }
            imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

            // Salvar otimizado
            switch ($mime) {
                case 'image/jpeg':
                    $saved = imagejpeg($dstImg, $destPath, $qualityJpeg);
                    break;
                case 'image/png':
                    // PNG quality: 0 (no compression) - 9
                    $saved = imagepng($dstImg, $destPath, 6);
                    break;
                case 'image/gif':
                    $saved = imagegif($dstImg, $destPath);
                    break;
                case 'image/webp':
                    if (function_exists('imagewebp')) {
                        $saved = imagewebp($dstImg, $destPath, 80);
                    } else {
                        // fallback: move_uploaded_file
                        $saved = move_uploaded_file($file['tmp_name'], $destPath);
                    }
                    break;
            }

            imagedestroy($srcImg);
            if (isset($dstImg)) imagedestroy($dstImg);
        }
    }

    // se não salvou via GD, faz move normal
    if (!$saved) {
        if (!move_uploaded_file($file['tmp_name'], $destPath)) {
            $_SESSION['messages'] = 'Falha ao salvar imagem.';
            $_SESSION['type'] = 'danger';
            logUpload(["status" => "error", "reason" => "move_failed", "original" => $originalName]);
            return false;
        }
    }

    // registre no log
    logUpload(["status" => "success", "file" => $filename, "original" => $originalName, "mime" => $mime, "size" => $file['size']]);

    return $filename;
}

function deletePhoto($filename) {
    if (empty($filename)) return;
    $path = (defined('UPLOADS_PATH') ? UPLOADS_PATH : __DIR__ . '/../../public/uploads/') . $filename;
    if (file_exists($path)) {
        @unlink($path);
    }
}

function logUpload($data = []) {
    $logDir = __DIR__ . '/../../logs/';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0755, true);
    }
    $logFile = $logDir . 'uploads.log';
    $entry = date('Y-m-d H:i:s') . " | " . ($_SERVER['REMOTE_ADDR'] ?? 'cli') . " | " . json_encode($data) . PHP_EOL;
    @file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
}
