<?php

namespace App\Filament\Pages;

use App\Models\M_Barang;
use App\Models\M_BarangKeluar;
use App\Models\M_BarangMasuk;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Response;

class LaporanPage extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-chart-bar';
    protected string $view = 'filament.pages.laporan';
    protected static ?string $navigationLabel = 'Laporan';
    protected static ?string $title = 'Laporan';
    protected static ?int $navigationSort = 1;

    public string $jenis = 'stok';
    public ?string $tanggal_dari = null;
    public ?string $tanggal_sampai = null;

    public static function canAccess(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public function mount(): void
    {
        $this->tanggal_dari = now()->startOfMonth()->format('Y-m-d');
        $this->tanggal_sampai = now()->format('Y-m-d');
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getQuery())
            ->columns($this->getColumns())
            ->filters($this->getTableFilters())
            ->filtersFormColumns(3)
            ->paginated(false);
    }

    private function getQuery(): Builder
    {
        return match ($this->jenis) {
            'masuk' => M_BarangMasuk::with(['barang', 'user'])
                ->when($this->tanggal_dari, fn ($q) => $q->whereDate('tanggal', '>=', $this->tanggal_dari))
                ->when($this->tanggal_sampai, fn ($q) => $q->whereDate('tanggal', '<=', $this->tanggal_sampai)),
            'keluar' => M_BarangKeluar::with(['barang', 'user'])
                ->when($this->tanggal_dari, fn ($q) => $q->whereDate('tanggal', '>=', $this->tanggal_dari))
                ->when($this->tanggal_sampai, fn ($q) => $q->whereDate('tanggal', '<=', $this->tanggal_sampai)),
            default => M_Barang::query()->orderBy('kategori')->orderBy('nama_barang'),
        };
    }

    private function getColumns(): array
    {
        if ($this->jenis === 'stok') {
            return [
                TextColumn::make('nama_barang')->label('Nama Barang')->searchable()->sortable(),
                TextColumn::make('kategori')->label('Kategori')->badge()
                    ->color(fn ($state) => $state === 'Kopi' ? 'warning' : 'success'),
                TextColumn::make('stok')->label('Stok')->sortable()
                    ->color(fn ($state) => $state <= 0 ? 'danger' : null),
                TextColumn::make('satuan')->label('Satuan'),
                TextColumn::make('harga')->label('Harga')->money('IDR')->sortable(),
            ];
        }

        if ($this->jenis === 'masuk') {
            return [
                TextColumn::make('tanggal')->label('Tanggal')->date('d/m/Y')->sortable(),
                TextColumn::make('barang.nama_barang')->label('Barang')->searchable(),
                TextColumn::make('jumlah')->label('Jumlah'),
                TextColumn::make('supplier')->label('Supplier')->default('-'),
                TextColumn::make('user.nama')->label('Dicatat Oleh'),
            ];
        }

        return [
            TextColumn::make('tanggal')->label('Tanggal')->date('d/m/Y')->sortable(),
            TextColumn::make('barang.nama_barang')->label('Barang')->searchable(),
            TextColumn::make('jumlah')->label('Jumlah'),
            TextColumn::make('tujuan')->label('Tujuan')->default('-'),
            TextColumn::make('user.nama')->label('Dicatat Oleh'),
        ];
    }

    private function getTableFilters(): array
    {
        return [
            Filter::make('jenis')
                ->form([
                    Select::make('jenis')
                        ->label('Jenis Laporan')
                        ->options([
                            'stok' => 'Rekap Stok',
                            'masuk' => 'Rekap Barang Masuk',
                            'keluar' => 'Rekap Barang Keluar',
                        ])
                        ->default('stok')
                        ->live()
                        ->afterStateUpdated(function ($state) {
                            $this->jenis = $state ?? 'stok';
                            $this->resetTable();
                        }),
                ])
                ->query(fn (Builder $query) => $query)
                ->indicateUsing(fn () => null),

            Filter::make('tanggal')
                ->form([
                    DatePicker::make('tanggal_dari')->label('Tanggal Dari')->default(now()->startOfMonth()),
                    DatePicker::make('tanggal_sampai')->label('Tanggal Sampai')->default(now()),
                ])
                ->query(function (Builder $query, array $data) {
                    $this->tanggal_dari = $data['tanggal_dari'] ?? null;
                    $this->tanggal_sampai = $data['tanggal_sampai'] ?? null;
                    return $query;
                })
                ->visible(fn () => $this->jenis !== 'stok')
                ->indicateUsing(fn () => null),
        ];
    }

    private function getData()
    {
        return $this->getQuery()->get();
    }

    public function exportExcel(): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $data = $this->getData();
        $jenis = $this->jenis;

        return Response::streamDownload(function () use ($data, $jenis) {
            $out = fopen('php://output', 'w');
            fputs($out, "\xEF\xBB\xBF");

            if ($jenis === 'stok') {
                fputcsv($out, ['No', 'Nama Barang', 'Kategori', 'Stok', 'Satuan', 'Harga'], ';');
                foreach ($data as $i => $row) {
                    fputcsv($out, [$i + 1, $row->nama_barang, $row->kategori, $row->stok, $row->satuan, $row->harga], ';');
                }
            } elseif ($jenis === 'masuk') {
                fputcsv($out, ['No', 'Tanggal', 'Barang', 'Jumlah', 'Supplier', 'Dicatat Oleh'], ';');
                foreach ($data as $i => $row) {
                    fputcsv($out, [$i + 1, $row->tanggal, $row->barang?->nama_barang, $row->jumlah, $row->supplier, $row->user?->nama], ';');
                }
            } else {
                fputcsv($out, ['No', 'Tanggal', 'Barang', 'Jumlah', 'Tujuan', 'Dicatat Oleh'], ';');
                foreach ($data as $i => $row) {
                    fputcsv($out, [$i + 1, $row->tanggal, $row->barang?->nama_barang, $row->jumlah, $row->tujuan, $row->user?->nama], ';');
                }
            }

            fclose($out);
        }, "laporan-{$jenis}-" . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv']);
    }

    public function exportPdf(): mixed
    {
        $data = $this->getData();
        $jenis = $this->jenis;
        $tanggalDari = $this->tanggal_dari;
        $tanggalSampai = $this->tanggal_sampai;

        $pdf = Pdf::loadView('laporan.pdf', compact('data', 'jenis', 'tanggalDari', 'tanggalSampai'))
            ->setPaper('a4', 'landscape');

        return response()->streamDownload(
            fn () => print($pdf->output()),
            "laporan-{$jenis}-" . now()->format('Ymd') . '.pdf'
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportExcel')
                ->label('Export Excel')
                ->icon('heroicon-o-table-cells')
                ->color('success')
                ->action('exportExcel'),

            Action::make('exportPdf')
                ->label('Export PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->action('exportPdf'),
        ];
    }
}
