<?php

$finder = PhpCsFixer\Finder::create()
	->in(__DIR__ . '/src');

return (new PhpCsFixer\Config())
	->setRiskyAllowed(false)
	->setRules([
		'@PSR12' => true,
		'@PHP85Migration' => true,

		'array_syntax' => ['syntax' => 'short'],
		'ordered_imports' => true,
		'no_unused_imports' => true,
		'single_quote' => true,
		'trailing_comma_in_multiline' => true,
	])
	->setFinder($finder);
