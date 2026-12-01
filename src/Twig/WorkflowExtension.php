<?php

namespace App\Twig;

use Psr\Container\ContainerInterface;
use Symfony\Component\DependencyInjection\Attribute\AutowireLocator;
use Symfony\Component\Workflow\Dumper\MermaidDumper;
use Twig\Attribute\AsTwigFunction;

class WorkflowExtension
{
    public function __construct(
        #[AutowireLocator('workflow', indexAttribute: 'name')]
        private readonly ContainerInterface $workflows,
    ) {
    }

    // This method is a hack to get all transitions, enabled or not.
    // This should be done only for a demo purpose
    #[AsTwigFunction('workflow_all_transitions')]
    public function getTransitions(string $name): array
    {
        return $this->workflows->get($name)->getDefinition()->getTransitions();
    }

    #[AsTwigFunction('workflow_dump')]
    public function dump(string $name, string $transitionType, ?object $subject = null): string
    {
        $dumper = new MermaidDumper($transitionType);
        $workflow = $this->workflows->get($name);

        return $dumper->dump(
            $workflow->getDefinition(),
            $subject ? $workflow->getMarking($subject) : null,
        );
    }
}
