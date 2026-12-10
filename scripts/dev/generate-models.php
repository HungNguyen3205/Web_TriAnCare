<?php

/**
 * Công cụ phát triển: sinh khung Eloquent model từ schema MySQL/MariaDB đang chạy.
 * Chỉ tạo file CHƯA tồn tại (không ghi đè model đã chỉnh tay).
 * Chạy: php scripts/dev/generate-models.php
 */

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

require __DIR__.'/../../vendor/autoload.php';
$app = require __DIR__.'/../../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$domains = [
    'Identity' => ['otp_codes', 'organizations', 'roles', 'permissions', 'organization_memberships', 'support_access_grants'],
    'Care' => ['care_profiles', 'family_groups', 'family_memberships', 'family_invitations', 'consent_grants', 'consent_events', 'care_assignments', 'emergency_contacts'],
    'Health' => ['medical_histories', 'allergies', 'health_documents', 'medications', 'medication_schedules', 'dose_events', 'care_tasks', 'care_task_events', 'care_plans', 'habit_goals', 'habit_logs', 'share_links', 'record_revisions'],
    'Devices' => ['device_models', 'device_capabilities', 'device_firmwares', 'devices', 'device_ownerships', 'device_credentials', 'device_link_tokens', 'sync_sessions', 'personal_ingestion_nonces'],
    'Measurements' => ['measurements', 'blood_pressure_readings', 'ecg_sessions', 'sleep_sessions', 'measurement_revisions'],
    'Alerts' => ['alert_rule_versions', 'escalation_policies', 'incidents', 'incident_events', 'incident_recipients', 'incident_acknowledgements', 'delivery_attempts', 'outbox_events'],
    'Clinical' => ['clinics', 'doctor_profiles', 'verification_records', 'services', 'availability_slots', 'doctor_time_off', 'appointments', 'appointment_events', 'consultation_notes'],
    'Messaging' => ['conversations', 'conversation_members', 'messages', 'message_attachments', 'video_sessions', 'notification_preferences', 'push_subscriptions', 'notification_templates'],
    'Assistant' => ['assistant_settings', 'assistant_conversations', 'assistant_messages', 'knowledge_documents', 'memory_entries', 'ai_usages'],
    'Community' => ['community_groups', 'community_group_members', 'community_profiles', 'posts', 'comments', 'reactions', 'content_reports', 'user_blocks', 'moderation_actions', 'articles', 'article_bookmarks', 'community_events', 'event_registrations', 'game_sessions'],
    'Commerce' => ['suppliers', 'product_categories', 'products', 'product_variants', 'carts', 'cart_items', 'addresses', 'vouchers', 'voucher_redemptions', 'orders', 'order_lines', 'inventory_reservations', 'return_requests', 'payments', 'refunds', 'webhook_events'],
    'Membership' => ['plans', 'entitlements', 'subscriptions', 'billing_events'],
    'Loyalty' => ['points_ledger', 'referral_codes', 'referral_attributions', 'commission_ledger', 'payout_requests'],
    'Platform' => ['audit_logs', 'retention_policies', 'export_requests', 'deletion_requests', 'feature_flags', 'provider_configurations', 'system_heartbeats', 'settings'],
];

$nameOverrides = [
    'doctor_time_off' => 'DoctorTimeOff',
    'points_ledger' => 'PointsLedgerEntry',
    'commission_ledger' => 'CommissionEntry',
    'personal_ingestion_nonces' => 'IngestionNonce',
    'ai_usages' => 'AiUsage',
    'medical_histories' => 'MedicalHistory',
];

$castOverrides = [
    'provider_configurations.settings' => 'encrypted:array',
    'device_credentials.signing_secret' => 'encrypted',
];

$className = fn (string $table) => $nameOverrides[$table] ?? Str::studly(Str::singular($table));

$fqcn = ['users' => 'App\\Models\\User'];
foreach ($domains as $domain => $tables) {
    foreach ($tables as $table) {
        $fqcn[$table] = "App\\Modules\\{$domain}\\Models\\".$className($table);
    }
}

$db = DB::getDatabaseName();
$jsonCols = [];
foreach (DB::select('SELECT TABLE_NAME t, CHECK_CLAUSE c FROM information_schema.CHECK_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = ?', [$db]) as $row) {
    if (preg_match('/json_valid\(`?(\w+)`?\)/i', $row->c, $m)) {
        $jsonCols[$row->t][] = $m[1];
    }
}
$fks = [];
foreach (DB::select('SELECT TABLE_NAME t, COLUMN_NAME c, REFERENCED_TABLE_NAME rt FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = ? AND REFERENCED_TABLE_NAME IS NOT NULL', [$db]) as $row) {
    $fks[$row->t][$row->c] = $row->rt;
}

$created = 0;
foreach ($domains as $domain => $tables) {
    foreach ($tables as $table) {
        $class = $className($table);
        $dir = __DIR__."/../../app/Modules/{$domain}/Models";
        $path = "{$dir}/{$class}.php";
        if (file_exists($path)) {
            continue;
        }
        @mkdir($dir, 0777, true);

        $columns = DB::select('SELECT COLUMN_NAME n, DATA_TYPE d, COLUMN_TYPE ct, COLUMN_KEY k FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? ORDER BY ORDINAL_POSITION', [$db, $table]);
        $names = array_map(fn ($c) => $c->n, $columns);
        $casts = [];
        $pk = null;
        foreach ($columns as $c) {
            if ($c->k === 'PRI' && $pk === null) {
                $pk = $c;
            }
            $key = "{$table}.{$c->n}";
            if (isset($castOverrides[$key])) {
                $casts[$c->n] = $castOverrides[$key];
            } elseif (in_array($c->n, $jsonCols[$table] ?? [], true)) {
                $casts[$c->n] = 'array';
            } elseif (in_array($c->d, ['datetime', 'timestamp'], true) && ! in_array($c->n, ['created_at', 'updated_at'], true)) {
                $casts[$c->n] = 'datetime';
            } elseif ($c->d === 'date') {
                $casts[$c->n] = 'date';
            } elseif ($c->ct === 'tinyint(1)') {
                $casts[$c->n] = 'boolean';
            } elseif ($c->d === 'decimal') {
                $casts[$c->n] = 'float';
            }
        }

        $body = "    protected \$table = '{$table}';\n\n    protected \$guarded = [];\n";
        $uses = ['Illuminate\\Database\\Eloquent\\Model'];
        $traits = [];

        if ($pk && $pk->n !== 'id') {
            $body .= "\n    protected \$primaryKey = '{$pk->n}';\n\n    public \$incrementing = false;\n\n    protected \$keyType = 'string';\n";
        }
        $hasCreated = in_array('created_at', $names, true);
        $hasUpdated = in_array('updated_at', $names, true);
        if (! $hasCreated && ! $hasUpdated) {
            $body .= "\n    public \$timestamps = false;\n";
        } elseif ($hasCreated && ! $hasUpdated) {
            $body .= "\n    public const UPDATED_AT = null;\n";
        }
        if (in_array('uuid', $names, true)) {
            $uses[] = 'App\\Support\\HasPublicUuid';
            $traits[] = 'HasPublicUuid';
        }
        if (in_array('deleted_at', $names, true)) {
            $uses[] = 'Illuminate\\Database\\Eloquent\\SoftDeletes';
            $traits[] = 'SoftDeletes';
        }
        if ($casts) {
            $body .= "\n    protected function casts(): array\n    {\n        return [\n";
            foreach ($casts as $col => $cast) {
                $body .= "            '{$col}' => '{$cast}',\n";
            }
            $body .= "        ];\n    }\n";
        }

        $relations = '';
        foreach ($fks[$table] ?? [] as $col => $refTable) {
            if (! isset($fqcn[$refTable])) {
                continue;
            }
            $method = Str::camel(preg_replace('/_id$/', '', $col));
            $target = $fqcn[$refTable];
            $short = class_basename($target);
            if ($target !== "App\\Modules\\{$domain}\\Models\\{$short}") {
                $uses[] = $target;
            }
            $uses[] = 'Illuminate\\Database\\Eloquent\\Relations\\BelongsTo';
            $relations .= "\n    public function {$method}(): BelongsTo\n    {\n        return \$this->belongsTo({$short}::class, '{$col}');\n    }\n";
        }

        $uses = array_unique($uses);
        sort($uses);
        $useLines = implode("\n", array_map(fn ($u) => "use {$u};", $uses));
        $traitLine = $traits ? '    use '.implode(', ', $traits).";\n\n" : '';

        file_put_contents($path, "<?php\n\nnamespace App\\Modules\\{$domain}\\Models;\n\n{$useLines}\n\nclass {$class} extends Model\n{\n{$traitLine}{$body}{$relations}}\n");
        $created++;
    }
}

echo "Created {$created} model files.\n";
