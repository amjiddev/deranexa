<?php

namespace App\DataTables;

use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Yajra\DataTables\EloquentDataTable;

/**
 * Base class for DataTable implementations
 * Provides backward compatibility for Yajra DataTables v13
 */
abstract class DataTableBase
{
    /**
     * Store column definitions for JavaScript configuration
     */
    protected array $columnDefinitions = [];

    /**
     * Process the DataTable
     * Returns either a JSON response for AJAX or a View for page requests
     */
    public function render(string $view, array $data = []): View|JsonResponse
    {
        if (request()->ajax()) {
            return $this->toJson();
        }

        // For non-AJAX requests, render the view with this DataTable instance
        return view($view, array_merge($data, ['dataTable' => $this]));
    }

    /**
     * Generate HTML table tag with DataTables attributes
     */
    public function table(array $attributes = []): string
    {
        $attrs = [];
        foreach ($attributes as $key => $value) {
            $attrs[] = "{$key}=\"{$value}\"";
        }
        $attrString = implode(' ', $attrs);
        
        $tableId = $this->getTableId();
        $columns = $this->getColumns();
        $theadHtml = '<thead><tr>';
        foreach ($columns as $column) {
            $theadHtml .= '<th>' . htmlspecialchars($column) . '</th>';
        }
        $theadHtml .= '</tr></thead>';
        
        return "<table id=\"{$tableId}\" {$attrString}>{$theadHtml}<tbody></tbody></table>";
    }

    /**
     * Get column headers for the table
     * Override in subclasses to provide column names
     */
    protected function getColumns(): array
    {
        return [];
    }

    /**
     * Get column definitions for DataTables JS initialization
     * Uses named columns from the DataTable response
     */
    protected function getColumnDefinitions(): array
    {
        // If not set, generate from columns
        if (!empty($this->columnDefinitions)) {
            return $this->columnDefinitions;
        }

        $columns = $this->getColumns();
        $definitions = [];
        
        // Get the list of column names that will be in the response
        $columnNames = $this->getResponseColumnNames();
        
        if (!empty($columnNames)) {
            // Use actual column names from the response
            foreach ($columnNames as $columnName) {
                $definitions[] = [
                    'data' => $columnName,
                    'name' => $columnName,
                ];
            }
        } else {
            // Fallback: create numeric indices matching column count
            foreach ($columns as $index => $header) {
                $definitions[] = [
                    'data' => (string) $index,
                    'name' => (string) $index,
                ];
            }
        }
        
        return $definitions;
    }

    /**
     * Get the list of column names that will be in the AJAX response
     * Override in subclasses to specify exact column order and names
     */
    protected function getResponseColumnNames(): array
    {
        return [];
    }

    /**
     * Generate initialization script for DataTables
     */
    public function scripts(array $attributes = []): string
    {
        $tableId = $this->getTableId();
        $url = $this->getAjaxUrl();
        $definitions = $this->getColumnDefinitions();
        $columnsJson = json_encode($definitions);
        
        return <<<JS
        <script>
        (function() {
            // Wait for jQuery and DataTables to be available
            function initDataTable() {
                // Check if jQuery and DataTables are loaded
                if (typeof jQuery === 'undefined') {
                    setTimeout(initDataTable, 100);
                    return;
                }
                if (typeof jQuery.fn.dataTable === 'undefined') {
                    setTimeout(initDataTable, 100);
                    return;
                }
                
                // Only initialize if table exists
                var table = jQuery('#{$tableId}');
                if (table.length === 0) {
                    return;
                }
                
                // Avoid re-initialization if already initialized
                if (jQuery.fn.DataTable.isDataTable('#{$tableId}')) {
                    return;
                }
                
                // Initialize DataTable
                table.DataTable({
                    processing: true,
                    serverSide: true,
                    ajax: '{$url}',
                    columns: {$columnsJson},
                    pageLength: 10,
                    lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                    searching: true,
                    ordering: true,
                    info: true,
                    paging: true,
                    dom: 'Bfrtip',
                    buttons: [
                        'copy', 'csv', 'excel', 'pdf', 'print'
                    ]
                });
            }
            
            // Start initialization when DOM is ready
            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initDataTable);
            } else {
                // DOM is already ready
                setTimeout(initDataTable, 0);
            }
        })();
        </script>
        JS;
    }

    /**
     * Get the DataTable as JSON (for AJAX requests)
     */
    public function toJson(): JsonResponse
    {
        $model = $this->getModel();
        $query = $this->query($model);

        // Create EloquentDataTable directly
        $dataTable = new EloquentDataTable($query);
        $dataTable->setRowId('id');

        // Apply columns if defined by subclass
        $dataTable = $this->applyColumns($dataTable);

        return $dataTable->toJson();
    }

    /**
     * Apply column definitions to the DataTable
     * Override in subclasses to customize columns
     */
    protected function applyColumns($dataTable)
    {
        return $dataTable;
    }

    /**
     * Get the table ID for DataTables initialization
     */
    protected function getTableId(): string
    {
        return 'dataTable'; // Override in subclasses if needed
    }

    /**
     * Get the AJAX URL for DataTables
     */
    protected function getAjaxUrl(): string
    {
        return request()->url();
    }

    /**
     * Get the query builder
     */
    abstract public function query(mixed $model);

    /**
     * Get the model instance
     */
    abstract protected function getModel();
}
