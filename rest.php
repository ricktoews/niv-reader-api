<?php
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use NIV\Passage as Passage;
use NIV\Drill as Drill;
use Titles\TitleMatches as TitleMatches;

require '/etc/php/connect/niv/pdo.php';
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . "/inc/maxverse.php";

$dbh = $memorizeDb;

$app = new \Slim\App;

//-----------------------------------------------------------------------------
// CORS
//-----------------------------------------------------------------------------
$app->add(function ($request, $response, $next) {
	$newResponse = $response
		->withHeader('Access-Control-Allow-Origin', '*')
		->withHeader('Access-Control-Allow-Headers', array('Content-Type', 'X-Requested-With', 'Authorization'))
		->withHeader('Access-Control-Allow-Methods', array('GET', 'POST', 'PUT', 'DELETE', 'OPTIONS'));

	if ($request->isOptions()) {
		return $newResponse;
	}

	return $next($request, $newResponse);
});

$app->get('/{name}', 'hello');

function hello(Request $req, Response $resp, $args) {
    error_log('rest.php hello; args ' . json_encode($args));
    $name = $args['name'];
    echo "Hello, $name!";
}

$app->get('/getpassage/{book}/{chapter}', 'getPassage');

function getPassage(Request $req, Response $resp, $args) {
    global $app;
    $book = $args['book'];
    $chapter = $args['chapter'];
    $verse = isset($args['verse']) ? $args['verse'] : '';
    if (!$book) {
        $data = get_object_vars(json_decode($app->request()->getBody()));
        $book = $data['book'];
        $chapter = $data['chapter'];
        $verse = isset($data['verse']) ? $data['verse'] : '';
    }

    $psg = new Passage($book, $chapter, $verse);
    $data = $psg->getScriptureText();
    echo json_encode($data);
}

$app->get('/titlematches/{str}', 'getTitleMatches');

function getTitleMatches(Request $req, Response $resp, $args) {
    $str = $args['str'];
    $matches = new TitleMatches();
    $data = $matches->get($str);
    echo json_encode($data);
}


$app->run();
