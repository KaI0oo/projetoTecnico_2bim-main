<?php
// Arquivo de diagnóstico para verificar problemas de configuração

echo "<h1>Diagnóstico da API</h1>";

// 1. Verificar se o mod_rewrite está habilitado
echo "<h2>1. Verificação do mod_rewrite</h2>";
if (function_exists('apache_get_modules')) {
    $modules = apache_get_modules();
    if (in_array('mod_rewrite', $modules)) {
        echo "✅ mod_rewrite está habilitado<br>";
    } else {
        echo "❌ mod_rewrite NÃO está habilitado<br>";
    }
} else {
    echo "⚠️ Não foi possível verificar o mod_rewrite (função não disponível)<br>";
}

// 2. Verificar se os arquivos existem
echo "<h2>2. Verificação de arquivos</h2>";
$files = [
    'api.php' => 'Arquivo principal da API',
    'api/src/routes/Roteador.php' => 'Roteador',
    'api/src/routes/Router.php' => 'Classe Router',
    'api/src/controllers/LoginControl.php' => 'Controlador de Login',
    'api/src/middleware/LoginMiddleware.php' => 'Middleware de Login',
    'api/src/middleware/AuthMiddleware.php' => 'Middleware de Autenticação',
    'MeuTokenJWT.php' => 'Classe JWT',
    '.htaccess' => 'Configuração do Apache'
];

foreach ($files as $file => $description) {
    if (file_exists($file)) {
        echo "✅ {$description}: {$file}<br>";
    } else {
        echo "❌ {$description}: {$file} (NÃO ENCONTRADO)<br>";
    }
}

// 3. Verificar se o Composer está funcionando
echo "<h2>3. Verificação do Composer</h2>";
if (file_exists('vendor/autoload.php')) {
    echo "✅ vendor/autoload.php existe<br>";
    try {
        require_once 'vendor/autoload.php';
        echo "✅ Autoload carregado com sucesso<br>";
    } catch (Exception $e) {
        echo "❌ Erro ao carregar autoload: " . $e->getMessage() . "<br>";
    }
} else {
    echo "❌ vendor/autoload.php não encontrado<br>";
}

// 4. Verificar se a biblioteca JWT está disponível
echo "<h2>4. Verificação da biblioteca JWT</h2>";
if (file_exists('vendor/firebase/php-jwt/src/JWT.php')) {
    echo "✅ Biblioteca JWT encontrada<br>";
} else {
    echo "❌ Biblioteca JWT não encontrada<br>";
}

// 5. Testar carregamento das classes
echo "<h2>5. Teste de carregamento de classes</h2>";
try {
    require_once "api/src/routes/Roteador.php";
    echo "✅ Roteador carregado com sucesso<br>";
    
    $roteador = new Roteador();
    echo "✅ Instância do Roteador criada com sucesso<br>";
    
} catch (Exception $e) {
    echo "❌ Erro ao carregar Roteador: " . $e->getMessage() . "<br>";
}

// 6. Verificar configuração do PHP
echo "<h2>6. Configuração do PHP</h2>";
echo "Versão do PHP: " . phpversion() . "<br>";
echo "allow_url_fopen: " . (ini_get('allow_url_fopen') ? 'ON' : 'OFF') . "<br>";
echo "file_get_contents: " . (function_exists('file_get_contents') ? 'Disponível' : 'NÃO disponível') . "<br>";

// 7. Verificar variáveis de ambiente
echo "<h2>7. Variáveis de ambiente</h2>";
echo "REQUEST_METHOD: " . ($_SERVER['REQUEST_METHOD'] ?? 'N/A') . "<br>";
echo "REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'N/A') . "<br>";
echo "SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'N/A') . "<br>";

// 8. Teste de conexão com banco de dados
echo "<h2>8. Teste de conexão com banco de dados</h2>";
try {
    require_once "api/src/db/Database.php";
    $db = new Database();
    echo "✅ Conexão com banco de dados estabelecida<br>";
} catch (Exception $e) {
    echo "❌ Erro na conexão com banco de dados: " . $e->getMessage() . "<br>";
}

echo "<h2>9. Teste de rota</h2>";
echo "Para testar a API, acesse: <a href='test-api.html'>test-api.html</a><br>";
echo "Para testar o login, acesse: <a href='login.html'>login.html</a><br>";

?>
