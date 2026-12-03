<?php
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Factory\AppFactory;
use Psr\Container\ContainerInterface;

// Templates
use Slim\Views\Twig;
use Slim\Views\TwigMiddleware;

// Minecraft query
use xPaw\MinecraftPing;
use xPaw\MinecraftPingException;

// Image Gallery
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

require __DIR__ . '/../vendor/autoload.php';

// Instantiate App
$app = AppFactory::create();

// Add error middleware (comment the following line in production)
//$app->addErrorMiddleware(true, true, true);

// Create Twig
$twig = Twig::create(__DIR__ . '/../templates', ['cache' => false]);

// Add Twig-View Middleware
$app->add(TwigMiddleware::create($app, $twig));

// Custom Error Handler for 404 and other error codes
$customErrorHandler = function (
    Request $request,
    Throwable $exception,
    bool $displayErrorDetails,
    bool $logErrors,
    bool $logErrorDetails,
        ?LoggerInterface $logger = null
) use ($twig, $app) {

    $response = $app->getResponseFactory()->createResponse();

    if ($exception instanceof Slim\Exception\HttpNotFoundException) {
        return $twig->render($response->withStatus(404), '404.twig');
    }

    // Handle other errors (500, etc.) if needed.
    // ...

    if ($response->getStatusCode() === 505) {
        $response->getBody()->write("HTTP Version Not Supported"); //prints the error message
        return $response->withStatus(505);
    }

    return $response;
};

// Add Error Middleware
$errorMiddleware = $app->addErrorMiddleware(true, true, true);
$errorMiddleware->setDefaultErrorHandler($customErrorHandler);

// Application settings
$images = [
    'headerImages' => [
        'banner.jpg',
        'banner1.jpg',
        'banner2.jpg',
        'banner3.jpg',
        'banner4.jpg',
    ],
];

$settings = [
    'minecraft' => [
        'host' => 'play.mithrandircraft.es',
        'port' => 25565,
        'timeout' => 3,
    ],
    'discord' => [
        'bot_token' => 'MTM2NTQ0NDYyNTM1OTE3NTcwMQ.GLvBZ6.CUZDEez9xiL4pFuqqmwCJZF9zhl8s0MRahnQic', // Replace with your actual bot token
        'channel_id' => '351757109693775892', // Replace with the ID of the Discord channel
    ],
    // ... other settings ...
];

$gallery = [
    'galleryDir' => __DIR__ . '/../www/gallery',
    'thumbnailDir' => __DIR__ . '/../www/thumbnails',
    'thumbnailWidth' => 200,
    'thumbnailHeight' => 200,
    'allowedExtensions' => ['jpg', 'jpeg', 'png', 'gif'],
];

// Ensure thumbnail directory exists
if (!file_exists($gallery['thumbnailDir'])) {
    if (!mkdir($gallery['thumbnailDir'], 0777, true)) {
        throw new \Exception('Failed to create thumbnail directory: ' . $gallery['thumbnailDir']);
    }
}

/**
 * Function to generate gallery images array
 * @param array $settings
 * @return array
 */
function getGalleryImages(array $gallery): array
{
    $images = [];
    $files = scandir($gallery['galleryDir']);
    if ($files === false) {
        return []; // Return empty array on error
    }

    foreach ($files as $file) {
        if ($file === '.' || $file === '..') {
            continue;
        }

        $filePath = $gallery['galleryDir'] . '/' . $file;
        $fileInfo = pathinfo($filePath);

        if (is_file($filePath) && in_array(strtolower($fileInfo['extension']), $gallery['allowedExtensions'])) {
            $fullsizePath = '/gallery/' . $file; // Path for full-size image in template
            $filename = $fileInfo['filename'];
            $thumbnailName = $filename . '.' . $gallery['thumbnailWidth'] . 'x' . $gallery['thumbnailHeight'] . '.jpg';
            $thumbnailPath = $gallery['thumbnailDir'] . '/' . $thumbnailName;
            $thumbnailPathForTemplate = '/thumbnails/' . $thumbnailName; //path for img tag in template.

            // Check if thumbnail exists, create if not
            if (!file_exists($thumbnailPath)) {
                try {
                    // Use ImageManager and Driver
                    $manager = new ImageManager(new Driver());
                    $img = $manager->read($filePath);

                    $img->cover($gallery['thumbnailWidth'], $gallery['thumbnailHeight']);
                    $img->save($thumbnailPath, 80); // Save as JPG with quality 80
                } catch (\Exception $e) {
                    error_log('Thumbnail creation failed for ' . $file . ': ' . $e->getMessage());
                    $thumbnailPathForTemplate = $fullsizePath; // Use full size if thumbnail fails.
                }
            }
            //get image size.
            try{
                $imageSize = getimagesize($filePath);
                $width = $imageSize[0];
                $height = $imageSize[1];
            } catch (\Exception $e){
                $width = 0;
                $height= 0;
                error_log("failed to get image size" . $e->getMessage());
            }

            $images[] = [
                'src' => $fullsizePath,
                'w' => $width,
                'h' => $height,
                'title' => $filename, // Use filename as title
                'thumb' => $thumbnailPathForTemplate, // Use the path for the thumbnail
            ];
        }
    }
    return $images;
}

/**
 * Function to fetch messages from a Discord channel using the bot token.
 * @param array $discordSettings An array containing the bot token and channel ID.
 * @return array|null An array of Discord messages or null on failure.
 */
function fetchDiscordMessages(array $discordSettings): ?array
{
    $botToken = $discordSettings['bot_token'];
    $channelId = $discordSettings['channel_id'];
    $apiUrl = "https://discord.com/api/v10/channels/{$channelId}/messages"; // Use the latest API version

    $headers = [
        'Authorization: Bot ' . $botToken,
        'Content-Type: application/json',
    ];

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);
    curl_close($ch);

    if ($response === false) {
        error_log("Error fetching data from Discord: " . curl_error($ch));
        return null;
    } else {
        $data = json_decode($response, true);
        if (is_array($data)) {
            //print_r($data);
            return $data;
        } else {
            error_log("Failed to decode JSON response from Discord: " . $response);
            return null;
        }
    }
}


// Routes
$app->get('/', function ($request, $response, $args) use ($settings, $images) {
    $view = \Slim\Views\Twig::fromRequest($request);
    $randomImage = $images['headerImages'][array_rand($images['headerImages'])];

    $minecraftData = null; // Initialize as null

    try {
		$query = new MinecraftPing( $settings['minecraft']['host'], $settings['minecraft']['port']);
		$minecraftData = $query->Query();
        //print_r($minecraftData);
	} catch( MinecraftPingException $e ) {
		//echo $e->getMessage();
	} finally {
		if( $query ) {
			$query->Close();
		}
	}

    return $view->render($response, 'inicio/home.twig', [
        'name' => 'Guest',
        'page_title' => 'Home',
        'banner_image' => $randomImage,
        'minecraft_data' => is_array($minecraftData) ? $minecraftData : [],
    ]);
});

// Inicio Chagelog
$app->get('/changelog', function ($request, $response, $args) use ($settings) {
    $view = \Slim\Views\Twig::fromRequest($request);

    // Fetch Discord messages
    $discordMessages = fetchDiscordMessages($settings['discord']);

    return $view->render($response, 'inicio/changelog.twig', [
        'name' => 'Guest',
        'page_title' => 'Home',
        'discord_messages' => is_array($discordMessages) ? array_reverse($discordMessages) : [],
    ]);
});


// Home Survial
$app->get('/survival', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'survival/home.twig', ['name' => 'Guest']);
});

// Home Boxpvp
$app->get('/boxpvp', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'boxpvp/home.twig', ['name' => 'Guest']);
});

// Informacion
$app->get('/informacion', function ($request, $response, $args) use ($settings, $images) {
    $view = \Slim\Views\Twig::fromRequest($request);

    $minecraftData = null;
    $query = null; // Initialize to avoid errors in 'finally' block

    try {
        $query = new MinecraftPing($settings['minecraft']['host'], $settings['minecraft']['port']);
        $minecraftData = $query->Query();
    } catch(MinecraftPingException $e) {
        // Silently fail or log error
    } finally {
        if ($query) {
            $query->Close();
        }
    }

    return $view->render($response, 'inicio/informacion.twig', [
        'name' => 'Guest',
        'page_title' => 'Información',
        'minecraft_data' => is_array($minecraftData) ? $minecraftData : [],
    ]);
});

// Comojugar
$app->get('/comojugar', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'inicio/comojugar.twig', ['name' => 'Guest']);
});

// Staff
$app->get('/staff', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'inicio/staff.twig', ['name' => 'Guest']);
});

// Clanes
$app->get('/clanes', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'survival/clanes.twig', ['name' => 'Guest']);
});

// Normas
$app->get('/normas', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'inicio/normas.twig', ['name' => 'Guest']);
});

// Comandos
$app->get('/comandos', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'inicio/comandos.twig', ['name' => 'Guest']);
});

// Comandos
$app->get('/comandosSurvival', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'survival/comandos.twig', ['name' => 'Guest']);
});

// Comandos
$app->get('/comandosFactions', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'factions/comandos.twig', ['name' => 'Guest']);
});

// Economia
$app->get('/economia', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'survival/economia.twig', ['name' => 'Guest']);
});

// EconomiaFactions
$app->get('/economiaFactions', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'factions/economia.twig', ['name' => 'Guest']);
});

// jefesFactions
$app->get('/jefesFactions', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'factions/jefesfactions.twig', ['name' => 'Guest']);
});

// Rangos
$app->get('/rangos', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'inicio/rangos.twig', ['name' => 'Guest']);
});

// Descargas
$app->get('/descargas', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'inicio/descargas.twig', ['name' => 'Guest']);
});

// Faq
$app->get('/faq', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'inicio/faq.twig', ['name' => 'Guest']);
});

// Faq
$app->get('/contribucion', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'inicio/contribucion.twig', ['name' => 'Guest']);
});

// Votar
$app->get('/votar', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'inicio/votar.twig', ['name' => 'Guest']);
});

// Imagenes
$app->get('/imagenes', function ($request, $response, $args) use ($gallery) {
    $view = \Slim\Views\Twig::fromRequest($request);
    $galleryImages = getGalleryImages($gallery);
    return $view->render($response, 'inicio/imagenes.twig', [
        'name' => 'Guest',
        'gallery_images' => is_array($galleryImages) ? $galleryImages : [],
    ]);
});

// Marry
$app->get('/marry', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'survival/marry.twig', ['name' => 'Guest']);
});

// Marry Factions
$app->get('/marryFactions', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'factions/marry.twig', ['name' => 'Guest']);
});


// Ranking survival
$app->get('/rankingsurvival', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'survival/ranking.twig', ['name' => 'Guest']);
});

// Ranking survival
$app->get('/rankingguilds', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'survival/guilds.twig', ['name' => 'Guest']);
});

// Ranking Faction Stats
$app->get('/rankingfactions', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'factions/ranking.twig', ['name' => 'Guest']);
});

// Factions
$app->get('/factions', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);
    return $view->render($response, 'factions/factions.twig', ['name' => 'Guest']);
});

//Api para las guilds
$app->get('/guilds', function ($request, $response, $args) {

    $baseUrl = 'http://play.mithrandircraft.es:8001/guilds.json?sql=select+GuildName%2C+TotalActivityPoints%2C+WeeklyActivityPoints%2C+Dens+from+Guilds+order+by+ID+limit+101';

    if (isset($baseUrl)) {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $baseUrl);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        $result = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        if($httpCode !== 200){
            $response->getBody()->write(json_encode(['error' => 'API Error', 'http_code' => $httpCode]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus($httpCode);
        }

        if (curl_errno($curl)) {
            $response->getBody()->write(json_encode(['error' => 'cURL Error: ' . curl_error($curl)]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(500); // Internal Server Error
        }

        curl_close($curl);

        $response->getBody()->write($result);
        return $response->withHeader('Content-Type', 'application/json');
    }

    return $response;
});

//Api para las factions stats
$app->get('/factionsstats', function ($request, $response, $args) {

    $baseUrl = 'http://play.mithrandircraft.es:8001/stats.json?sql=select%0D%0A++*%0D%0Afrom%0D%0A++stats%0D%0AORDER+BY%0D%0A++kills+desc';

    if (isset($baseUrl)) {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $baseUrl);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        $result = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        if($httpCode !== 200){
            $response->getBody()->write(json_encode(['error' => 'API Error', 'http_code' => $httpCode]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus($httpCode);
        }

        if (curl_errno($curl)) {
            $response->getBody()->write(json_encode(['error' => 'cURL Error: ' . curl_error($curl)]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(500); // Internal Server Error
        }

        curl_close($curl);

        $response->getBody()->write($result);
        return $response->withHeader('Content-Type', 'application/json');
    }

    return $response;
});

$app->get('/consultas', function ($request, $response, $args) {
    $tipo = $request->getQueryParams()['tipo'] ?? null; // Get 'tipo' from query params

    $key = 'EStmSd9zXJzUoABZyo9QCzBus1JKh4ZlCkobQbKO4de62GYTUeGNI6FUdeaO';
    $baseUrl = 'http://play.mithrandircraft.es:4000/mithrandircraft/api/v1/';

    if ($tipo === 'baneados') {
        $url = $baseUrl . 'first-50-punishments?key=' . $key;
    } elseif ($tipo === 'curas') {
        $url = $baseUrl . 'priests?key=' . $key;
    } elseif ($tipo === 'parejas') {
        $url = $baseUrl . 'partners?key=' . $key;
    } elseif ($tipo === 'stats') {
        $url = $baseUrl . 'pvpstats?key=' . $key;
    } else {
        // Handle invalid or missing 'tipo' parameter
        $response->getBody()->write(json_encode(['error' => 'Invalid or missing tipo parameter']));
        return $response->withHeader('Content-Type', 'application/json')->withStatus(400); // Bad Request
    }

    if (isset($url)) {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_URL, $url);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
        $result = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        if($httpCode !== 200){
            $response->getBody()->write(json_encode(['error' => 'API Error', 'http_code' => $httpCode]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus($httpCode);
        }

        if (curl_errno($curl)) {
            $response->getBody()->write(json_encode(['error' => 'cURL Error: ' . curl_error($curl)]));
            return $response->withHeader('Content-Type', 'application/json')->withStatus(500); // Internal Server Error
        }

        curl_close($curl);

        $response->getBody()->write($result);
        return $response->withHeader('Content-Type', 'application/json');
    }

    return $response;

    /*
      http://localhost:8080/consultas?tipo=baneados
      http://localhost:8080/consultas?tipo=curas
      http://localhost:8080/consultas?tipo=parejas
      http://localhost:8080/consultas?tipo=stats
      http://localhost:8080/consultas?tipo=invalid
    */
});

// Define the map of codes to file names
$SECRETS_MAP = [
    'ALPHA789' => 'monopotito.md',
    'BETA456'  => 'beta_report.md',
    'GAMMA101' => 'gamma_plans.md',
];
$MARKDOWN_DIR = __DIR__ . '/../www/markdown/'; // Ensure this path is correct

// ------------------------------------------------------------------
// GET: Display the form (CORRECTED)
// ------------------------------------------------------------------
$app->get('/secretos', function ($request, $response, $args) {
    $view = \Slim\Views\Twig::fromRequest($request);

    // Pass ALL variables the template expects, even if null/empty initially.
    return $view->render($response, 'survival/secretos.twig', [
        'page_title' => 'Secretos',
        'content' => null,
        'error' => null,
        'name' => 'Guest'
    ]);
});

// ------------------------------------------------------------------
// POST: Handle form submission and load raw Markdown
// ------------------------------------------------------------------
$app->post('/secretos', function ($request, $response, $args) use ($SECRETS_MAP, $MARKDOWN_DIR) {
    $view = \Slim\Views\Twig::fromRequest($request);
    $data = $request->getParsedBody();
    $input_code = $data['code'] ?? '';
    $content = null;
    $error = null;

    if (isset($SECRETS_MAP[$input_code])) {
        $filename = $SECRETS_MAP[$input_code];
        $filepath = $MARKDOWN_DIR . $filename;

        if (file_exists($filepath)) {
            $content = file_get_contents($filepath);
            // Add a dynamic title to the content
            $content = "# Desbloqueado: " . str_replace(['_', '.md'], [' ', ''], $filename) . "\n\n" . $content;
        } else {
            $error = 'Error: El archivo asociado al código no se encontró.';
        }
    } else {
        $error = 'Código incorrecto. Inténtalo de nuevo.';
    }

    return $view->render($response, 'survival/secretos.twig', [
        'page_title' => 'Secretos',
        'content' => $content, // Raw Markdown text (or null if error)
        'error' => $error,
        'name' => 'Guest'
    ]);
});
$app->run();
