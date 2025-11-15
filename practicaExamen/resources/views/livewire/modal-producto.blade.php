<div class="modal show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5)">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">
                    {{ $producto_id ? 'Editar Producto' : 'Nuevo Producto' }}
                </h5>
                <button type="button" wire:click="closeModal" class="btn-close"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" wire:model="nombre" class="form-control">
                    @error('nombre') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <input type="text" wire:model="descripcion" class="form-control">
                    @error('descripcion') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" step="0.01" wire:model="precio" class="form-control">
                    @error('precio') <span class="text-danger">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock</label>
                    <input type="number" wire:model="stock" class="form-control">
                    @error('stock') <span class="text-danger">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" wire:click="closeModal" class="btn btn-secondary">
                    Cancelar
                </button>

                <button type="button" wire:click="store" class="btn btn-primary">
                    Guardar
                </button>
            </div>

        </div>
    </div>
</div>
