<?php

namespace App\Services;

final class PowerBIService
{
    public function status(): array
    {
        $configured = (bool) config('3t.powerbi.enabled')
            && filled(config('3t.powerbi.tenant_id'))
            && filled(config('3t.powerbi.client_id'))
            && filled(config('3t.powerbi.client_secret'))
            && filled(config('3t.powerbi.workspace_id'));

        return [
            'status' => $configured ? 'configured' : 'not_configured',
            'enabled' => (bool) config('3t.powerbi.enabled'),
            'workspace_id_present' => filled(config('3t.powerbi.workspace_id')),
            'reports' => [],
        ];
    }

    public function reports(): array
    {
        return ['status' => $this->status()['status'], 'reports' => []];
    }

    public function embeddedConfiguration(): array
    {
        return ['status' => 'not_configured', 'message' => 'Les accès Microsoft Entra ID et les licences Power BI ne sont pas configurés.'];
    }
}
