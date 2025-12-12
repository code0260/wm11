<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds comprehensive indexes for better query performance
     */
    public function up(): void
    {
        // === CONTRACTS TABLE ===
        if (Schema::hasTable('contracts')) {
            Schema::table('contracts', function (Blueprint $table) {
                // Index for filtering contracts by user
                if (!$this->indexExists('contracts', 'contracts_user_id_index')) {
                    $table->index('user_id', 'contracts_user_id_index');
                }
                
                // Index for filtering contracts by product
                if (!$this->indexExists('contracts', 'contracts_product_id_index')) {
                    $table->index('product_id', 'contracts_product_id_index');
                }
                
                // Index for warranty expiration queries
                if (!$this->indexExists('contracts', 'contracts_warranty_end_date_index')) {
                    $table->index('warranty_end_date', 'contracts_warranty_end_date_index');
                }
                
                // Composite index for active contracts
                if (!$this->indexExists('contracts', 'contracts_warranty_active_index')) {
                    $table->index(['user_id', 'warranty_end_date'], 'contracts_warranty_active_index');
                }
                
                // Index for contract type queries
                if (!$this->indexExists('contracts', 'contracts_contract_type_index')) {
                    $table->index('contract_type', 'contracts_contract_type_index');
                }
            });
        }

        // === MAINTENANCE APPOINTMENTS TABLE ===
        if (Schema::hasTable('maintenance_appointments')) {
            Schema::table('maintenance_appointments', function (Blueprint $table) {
                // Index for filtering by contract
                if (!$this->indexExists('maintenance_appointments', 'maintenance_appointments_contract_id_index')) {
                    $table->index('contract_id', 'maintenance_appointments_contract_id_index');
                }
                
                // Index for appointment date queries (upcoming appointments)
                if (!$this->indexExists('maintenance_appointments', 'maintenance_appointments_date_index')) {
                    $table->index('appointment_date', 'maintenance_appointments_date_index');
                }
                
                // Index for status filtering
                if (!$this->indexExists('maintenance_appointments', 'maintenance_appointments_status_index')) {
                    $table->index('status', 'maintenance_appointments_status_index');
                }
                
                // Composite index for upcoming appointments by status
                if (!$this->indexExists('maintenance_appointments', 'maintenance_appointments_upcoming_index')) {
                    $table->index(['appointment_date', 'status'], 'maintenance_appointments_upcoming_index');
                }
            });
        }

        // === PRODUCT DOCUMENTS TABLE ===
        if (Schema::hasTable('product_documents')) {
            Schema::table('product_documents', function (Blueprint $table) {
                // Index for product documents lookup
                if (!$this->indexExists('product_documents', 'product_documents_product_id_index')) {
                    $table->index('product_id', 'product_documents_product_id_index');
                }
            });
        }

        // === REPORTS TABLE ===
        if (Schema::hasTable('reports')) {
            Schema::table('reports', function (Blueprint $table) {
                // Index for user reports
                if (!$this->indexExists('reports', 'reports_user_id_index')) {
                    $table->index('user_id', 'reports_user_id_index');
                }
                
                // Index for contract reports
                if (!$this->indexExists('reports', 'reports_contract_id_index')) {
                    $table->index('contract_id', 'reports_contract_id_index');
                }
                
                // Index for date queries
                if (!$this->indexExists('reports', 'reports_report_date_index')) {
                    $table->index('report_date', 'reports_report_date_index');
                }
            });
        }

        // === WEBSITE VISITS TABLE ===
        if (Schema::hasTable('website_visits')) {
            Schema::table('website_visits', function (Blueprint $table) {
                // Index for date-based queries (analytics)
                if (!$this->indexExists('website_visits', 'website_visits_visited_at_index')) {
                    $table->index('visited_at', 'website_visits_visited_at_index');
                }
            });
        }

        // === PRODUCTS TABLE - Additional indexes ===
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                // Index for slug lookups (very common)
                if (!$this->indexExists('products', 'products_slug_index')) {
                    $table->index('slug', 'products_slug_index');
                }
                
                // Index for category and brand combined with status
                if (!$this->indexExists('products', 'products_category_brand_index')) {
                    $table->index(['category_id', 'brand_id'], 'products_category_brand_index');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('contracts')) {
            Schema::table('contracts', function (Blueprint $table) {
                $table->dropIndex('contracts_user_id_index');
                $table->dropIndex('contracts_product_id_index');
                $table->dropIndex('contracts_warranty_end_date_index');
                $table->dropIndex('contracts_warranty_active_index');
                $table->dropIndex('contracts_contract_type_index');
            });
        }

        if (Schema::hasTable('maintenance_appointments')) {
            Schema::table('maintenance_appointments', function (Blueprint $table) {
                $table->dropIndex('maintenance_appointments_contract_id_index');
                $table->dropIndex('maintenance_appointments_date_index');
                $table->dropIndex('maintenance_appointments_status_index');
                $table->dropIndex('maintenance_appointments_upcoming_index');
            });
        }

        if (Schema::hasTable('product_documents')) {
            Schema::table('product_documents', function (Blueprint $table) {
                $table->dropIndex('product_documents_product_id_index');
            });
        }

        if (Schema::hasTable('reports')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->dropIndex('reports_user_id_index');
                $table->dropIndex('reports_contract_id_index');
                $table->dropIndex('reports_report_date_index');
            });
        }

        if (Schema::hasTable('website_visits')) {
            Schema::table('website_visits', function (Blueprint $table) {
                $table->dropIndex('website_visits_visited_at_index');
            });
        }

        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropIndex('products_slug_index');
                $table->dropIndex('products_category_brand_index');
            });
        }
    }

    /**
     * Check if an index exists
     */
    private function indexExists(string $table, string $index): bool
    {
        $connection = Schema::getConnection();
        $driver = $connection->getDriverName();

        if ($driver === 'sqlite') {
            $result = $connection->selectOne(
                "SELECT name FROM sqlite_master WHERE type='index' AND name=?",
                [$index]
            );
            return $result !== null;
        } else {
            $database = $connection->getDatabaseName();
            $result = $connection->selectOne(
                'SELECT COUNT(*) as count FROM information_schema.statistics 
                 WHERE table_schema = ? AND table_name = ? AND index_name = ?',
                [$database, $table, $index]
            );
            return $result && $result->count > 0;
        }
    }
};

