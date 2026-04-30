<?php

function getDockerContainers() {
    $url = "http://docker_proxy:2375/containers/json?all=true";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if (curl_errno($ch)) {
        throw new Exception('Erro na conexão: ' . curl_error($ch));
    }

    curl_close($ch);

    if ($httpCode !== 200) {
        throw new Exception("Erro na API: Código $httpCode");
    }

    return json_decode($response, true);
}

function truncate($text, $limit = 25) {
    if (strlen($text) > $limit) {
        return substr($text, 0, $limit) . "...";
    }
    return $text;
}

try {
    $containers = getDockerContainers();
} catch (Exception $e) {
    echo "Error while loading data: " . $e->getMessage();
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Docker</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f9; padding: 20px; }
        .container-card { 
            background: white; border-radius: 8px; padding: 15px; margin-bottom: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-left: 5px solid #2ecc71;
        }
        .container-card.running { border-left-color: #2ecc71; }
        .container-card.exited { border-left-color: #e74c3c; }
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 0.8em; color: white; }
        .bg-green { background: #2ecc71; }
        .btn-link { 
            display: inline-block; margin-top: 10px; padding: 8px 12px; 
            background: #3498db; color: white; text-decoration: none; border-radius: 4px; 
        }
        .btn-link:hover { background: #2980b9; }
    </style>
</head>
<body>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Docker Grid Monitor</title>
    <style>
        .container-grid {
            display: grid;
            /* Creates columns that are at least 300px wide */
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            padding: 20px;
        }
        .card {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.1);
            background-color: #f9f9f9;
        }
        .card h3 { margin-top: 0; color: #333; }
        .status { font-weight: bold; color: green; }
        .card p{
            white-space: nowrap;      /* Keep text on one line */
            overflow: hidden;         /* Hide the part that spills out */
            text-overflow: ellipsis;  /* Add the "..." automatically */
            max-width: 250px;         /* Define the limit */
        }
    </style>
</head>
<body>
    <h1>Docker Containers</h1>
    <div class="container-grid">
        <?php foreach ($containers as $container): ?>
            <div class="card">
                <h3><?= ltrim($container['Names'][0], '/') ?></h3>
                <p><strong>Image:</strong> <?= $container['Image']?></p>
                <p><strong>Status:</strong> <span class="status"><?= $container['Status'] ?></span></p>
                <p><strong>Ports:</strong> 
                    <?php 
                    $allPublicPorts = array_column($container['Ports'], 'PublicPort');
                    $uniquePorts = array_unique(array_filter($allPublicPorts));

                    $currentHost = $_SERVER['HTTP_HOST'];
                    $hostOnly = explode(':', $currentHost)[0];

                    if (empty($uniquePorts)): ?>
                        <span>N/A</span>
                    <?php else: ?>
                        <?php foreach ($uniquePorts as $port): ?>
                            <a href="http://<?= $hostOnly ?>:<?= $port ?>" target="_blank">
                                <?= $port ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </p>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>