<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* vendas_mes.html */
class __TwigTemplate_399e72728c55f3c6e8abe2e740f4857f extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "
<canvas id=\"bar-chart\" height=\"400\"></canvas>

<script>
  new Chart(document.getElementById(\"bar-chart\"), {
    type: 'bar',
    data: {
      labels: ";
        // line 8
        yield ($context["labels"] ?? null);
        yield ",
    datasets: [
    {
      backgroundColor: ['rgba(220,57,18, 0.5)', 'rgba(255,153,0, 0.5)', 'rgba(16,150,24, 0.5)', 'rgba(153,0,153,0.5)', 'rgba(59,62,172,0.5)', 'rgba(0,153,198,0.5)', 'rgba(221,68,119,0.5)', 'rgba(102,170,0,0.5)', 'rgba(184,46,46,0.5)', 'rgba(49,99,149,0.5)', 'rgba(153,68,153,0.5)', 'rgba(34,170,153,0.5)', 'rgba(170,170,17,0.5)', 'rgba(102,51,204,0.5)', 'rgba(230,115,0,0.5)', 'rgba(139,7,7,0.5)', 'rgba(50,146,98,0.5)', 'rgba(85,116,166,0.5)', 'rgba(59,62,172,0.5)'],
      data: ";
        // line 12
        yield ($context["data"] ?? null);
        yield ",
    borderWidth: 2,
    borderColor: ['rgb(220,57,18)', 'rgb(255,153,0)', 'rgb(16,150,24)', 'rgb(153,0,153)', 'rgb(59,62,172)', 'rgb(0,153,198)', 'rgb(221,68,119)', 'rgb(102,170,0)', 'rgb(184,46,46)', 'rgb(49,99,149)', 'rgb(153,68,153)', 'rgb(34,170,153)', 'rgb(170,170,17)', 'rgb(102,51,204)', 'rgb(230,115,0)', 'rgb(139,7,7)', 'rgb(50,146,98)', 'rgb(85,116,166)', 'rgb(59,62,172)'],
      }
  ]
  },
    options: {
    legend: { display: false },
    maintainAspectRatio: false,
    title: {
      display: true,
      text: '";
        // line 23
        yield $this->env->getRuntime('Twig\Runtime\EscaperRuntime')->escape(($context["title"] ?? null), "html", null, true);
        yield "'
    }
  }
 });
</script>";
        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "vendas_mes.html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  72 => 23,  58 => 12,  51 => 8,  42 => 1,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "vendas_mes.html", "C:\\xampp\\htdocs\\JFast\\App\\Resources\\vendas_mes.html");
    }
}
