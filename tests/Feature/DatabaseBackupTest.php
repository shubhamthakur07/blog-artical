<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\DatabaseBackupService;
use Illuminate\Database\ConnectionInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Mockery;
use PDO;
use PDOStatement;
use Tests\TestCase;

class DatabaseBackupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guest_and_non_admin_cannot_download_database_backup(): void
    {
        $this->get('/admin/backup/download')->assertRedirect('/login');

        $regularUser = User::factory()->create(['is_admin' => false]);
        $this->actingAs($regularUser)
            ->get('/admin/backup/download')
            ->assertStatus(403);
    }

    public function test_admin_can_download_valid_sql_backup(): void
    {
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $response = $this->actingAs($admin)->get('/admin/backup/download');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/sql; charset=UTF-8');

        $disposition = (string) $response->headers->get('Content-Disposition');
        $this->assertMatchesRegularExpression('/attachment;\s*filename="?backup-[a-z0-9]+-\d{4}-\d{2}-\d{2}_\d{6}\.sql"?/i', $disposition);

        $sql = $response->streamedContent();

        $this->assertStringContainsString('CREATE TABLE', $sql);
        $this->assertStringContainsString('INSERT INTO', $sql);
        $this->assertStringContainsString('admin@example.com', $sql);
        $this->assertStringContainsString('articles', $sql);
        $this->assertStringContainsString('site_settings', $sql);

        // Verify the exported SQL executes cleanly on a fresh SQLite database
        $freshPdo = new PDO('sqlite::memory:');
        $freshPdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $freshPdo->exec($sql);

        $adminEmail = $freshPdo
            ->query("SELECT email FROM users WHERE email = 'admin@example.com'")
            ->fetchColumn();

        $this->assertSame('admin@example.com', $adminEmail);
    }

    public function test_pgsql_backup_generates_valid_postgres_sql_dump(): void
    {
        $schemaStmt = Mockery::mock(PDOStatement::class);
        $schemaStmt->shouldReceive('fetchColumn')->once()->andReturn('public');

        $seqStmt = Mockery::mock(PDOStatement::class);
        $seqStmt->shouldReceive('execute')->with(['public'])->once();
        $seqStmt->shouldReceive('fetchAll')->with(PDO::FETCH_ASSOC)->once()->andReturn([
            [
                'sequencename' => 'articles_id_seq',
                'start_value' => 1,
                'increment_by' => 1,
                'min_value' => 1,
                'max_value' => 9223372036854775807,
                'cache_size' => 1,
                'cycle' => false,
            ],
        ]);

        $tablesStmt = Mockery::mock(PDOStatement::class);
        $tablesStmt->shouldReceive('execute')->with(['public'])->once();
        $tablesStmt->shouldReceive('fetchAll')->with(PDO::FETCH_COLUMN)->once()->andReturn(['articles']);

        $colsStmt = Mockery::mock(PDOStatement::class);
        $colsStmt->shouldReceive('execute')->with(['public', 'articles'])->once();
        $colsStmt->shouldReceive('fetchAll')->with(PDO::FETCH_ASSOC)->once()->andReturn([
            [
                'column_name' => 'id',
                'data_type' => 'bigint',
                'not_null' => true,
                'column_default' => "nextval('articles_id_seq'::regclass)",
                'identity' => '',
                'generated' => '',
            ],
            [
                'column_name' => 'title',
                'data_type' => 'character varying(255)',
                'not_null' => true,
                'column_default' => null,
                'identity' => '',
                'generated' => '',
            ],
            [
                'column_name' => 'is_featured',
                'data_type' => 'boolean',
                'not_null' => true,
                'column_default' => 'false',
                'identity' => '',
                'generated' => '',
            ],
        ]);

        $consStmt = Mockery::mock(PDOStatement::class);
        $consStmt->shouldReceive('execute')->with(['public', 'articles'])->once();
        $consStmt->shouldReceive('fetchAll')->with(PDO::FETCH_ASSOC)->once()->andReturn([
            [
                'name' => 'articles_pkey',
                'type' => 'p',
                'definition' => 'PRIMARY KEY (id)',
            ],
            [
                'name' => 'articles_category_id_foreign',
                'type' => 'f',
                'definition' => 'FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE',
            ],
        ]);

        $idxStmt = Mockery::mock(PDOStatement::class);
        $idxStmt->shouldReceive('execute')->with(['public', 'articles'])->once();
        $idxStmt->shouldReceive('fetchAll')->with(PDO::FETCH_COLUMN)->once()->andReturn([
            'CREATE INDEX articles_status_idx ON public.articles USING btree (status)',
        ]);

        $ownStmt = Mockery::mock(PDOStatement::class);
        $ownStmt->shouldReceive('execute')->with(['public'])->once();
        $ownStmt->shouldReceive('fetchAll')->with(PDO::FETCH_ASSOC)->once()->andReturn([
            [
                'seq_name' => 'articles_id_seq',
                'table_name' => 'articles',
                'column_name' => 'id',
            ],
        ]);

        $rowsStmt = Mockery::mock(PDOStatement::class);
        $rowsStmt->shouldReceive('fetch')->with(PDO::FETCH_ASSOC)->andReturn(
            ['id' => 1, 'title' => "Chef's Focaccia", 'is_featured' => true],
            false
        );

        $seqStateStmt = Mockery::mock(PDOStatement::class);
        $seqStateStmt->shouldReceive('fetch')->with(PDO::FETCH_ASSOC)->once()->andReturn([
            'last_value' => 1,
            'is_called' => true,
        ]);

        $pdo = Mockery::mock(PDO::class);
        $pdo->shouldReceive('query')->with('SELECT current_schema()')->once()->andReturn($schemaStmt);
        $pdo->shouldReceive('query')->with('SELECT "id", "title", "is_featured" FROM "public"."articles"')->once()->andReturn($rowsStmt);
        $pdo->shouldReceive('query')->with('SELECT last_value, is_called FROM "public"."articles_id_seq"')->once()->andReturn($seqStateStmt);
        $pdo->shouldReceive('quote')->andReturnUsing(fn (string $v): string => "'" . str_replace("'", "''", $v) . "'");

        $pdo->shouldReceive('prepare')->andReturnUsing(function (string $sql) use ($seqStmt, $tablesStmt, $colsStmt, $consStmt, $idxStmt, $ownStmt) {
            return match (true) {
                str_contains($sql, 'FROM pg_sequences') => $seqStmt,
                str_contains($sql, 'FROM pg_tables') => $tablesStmt,
                str_contains($sql, 'FROM pg_attribute a') => $colsStmt,
                str_contains($sql, 'FROM pg_indexes i') => $idxStmt,
                str_contains($sql, 'FROM pg_constraint con') => $consStmt,
                str_contains($sql, 'FROM pg_class s') => $ownStmt,
                default => throw new \RuntimeException("Unexpected SQL prepared: {$sql}"),
            };
        });

        $connection = Mockery::mock(ConnectionInterface::class);
        $connection->shouldReceive('getDriverName')->andReturn('pgsql');
        $connection->shouldReceive('getPdo')->andReturn($pdo);

        DB::shouldReceive('connection')->with('pgsql_mock')->andReturn($connection);

        $stream = fopen('php://memory', 'wb+');
        $service = new DatabaseBackupService();
        $service->streamSqlBackup('pgsql_mock', $stream);
        rewind($stream);
        $sql = stream_get_contents($stream);
        fclose($stream);

        $this->assertStringContainsString('SET search_path = "public", public;', $sql);
        $this->assertStringContainsString('DROP TABLE IF EXISTS "public"."articles" CASCADE;', $sql);
        $this->assertStringContainsString('CREATE SEQUENCE "public"."articles_id_seq"', $sql);
        $this->assertStringContainsString('CREATE TABLE "public"."articles"', $sql);
        $this->assertStringContainsString('CONSTRAINT "articles_pkey" PRIMARY KEY (id)', $sql);
        $this->assertStringContainsString('ALTER SEQUENCE "public"."articles_id_seq" OWNED BY "public"."articles"."id";', $sql);
        $this->assertStringContainsString("INSERT INTO \"public\".\"articles\" (\"id\", \"title\", \"is_featured\") VALUES\n    (1, 'Chef''s Focaccia', TRUE);", $sql);
        $this->assertStringContainsString('CREATE INDEX articles_status_idx ON public.articles USING btree (status);', $sql);
        $this->assertStringContainsString('ALTER TABLE ONLY "public"."articles" ADD CONSTRAINT "articles_category_id_foreign" FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE;', $sql);
        $this->assertStringContainsString("SELECT pg_catalog.setval('public.articles_id_seq', 1, true);", $sql);
        $this->assertStringContainsString('COMMIT;', $sql);
    }
}
