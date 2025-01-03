
@push('script')
@if (session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                title: 'Success !',
                text: "{{ session('success') }}",
                icon: 'success',
            });
        });
        Swal.fire({
                title: 'Success !',
                text: "{{ session('success') }}",
                icon: 'success',
            });
    </script>
@endif

@push('script')

{{-- 
<div>
    @push('script')
        
    @if(session('success'))
        <script>
            Swal.fire({title:"Kamu Berhasil",text:"{{ session('success') }}!",icon:"success",})
        </script>
    @elseif(session('warning'))
        <script>
            Swal.fire({title:"Pemberitahuan",text:"{{ session('warning') }}!",icon:"warning",})
        </script>
    @endif
        <script>
            Livewire.on('alert-warning',function(data){
                Swal.fire({title:"Pemberitahuan",text:data,icon:"warning",})
            })
            Livewire.on('alert-success',function(data){
                Swal.fire({title:"Kamu Berhasil",text:data,icon:"success",})
            })
        </script>
    @endpush
</div> --}}
{{-- 
@push('script')
<script>
    function terima(){
        Swal.fire({
            title: "Anda Yakin?",
            text: "Terima pengajuan kebutuhan {{ $pengajuan->nama_barang }} dari {{ $pengajuan->by->name }} untuk lokasi {{ $pengajuan->lokasi->nama_lokasi }} dan buat rencana belanja",
            icon: "warning",
            showCancelButton: !0,
            confirmButtonText: "Ya, Terima!",
            cancelButtonText: "Tidak, Batal!",
            confirmButtonClass: "btn btn-primary mt-2",
            cancelButtonClass: "btn btn-secondary ms-2 mt-2",
            buttonsStyling: !1
        })
        .then(function (result) {
            if(result.isConfirmed){
            @this.terima();
            }
        
        })
    }
    function tolak() {
        Swal.fire({
            title: "Anda yakin?",
            text: "Tolak pengajuan kebutuhan {{ $pengajuan->nama_barang }} dari {{ $pengajuan->by->name }} untuk lokasi {{ $pengajuan->lokasi->nama_lokasi }}?",
            input: 'textarea',
            inputPlaceholder: 'Masukkan alasan penolakan...',
            icon: "warning",
            showCancelButton: !0,
            confirmButtonText: "Ya, Tolak",
            cancelButtonText: "Tidak, Batal",
            confirmButtonClass: "btn btn-danger mt-2",
            cancelButtonClass: "btn btn-secondary ms-2 mt-2",
            buttonsStyling: !1
        }).then((result) => {
            if (result.isConfirmed) {
                @this.tolak(result.value)
                // Tindakan jika tombol "Ya, Terima" ditekan
                // Lakukan tindakan terkait penerimaan
            } else if (result.dismiss === Swal.DismissReason.cancel) {
                // Tindakan jika tombol "Tidak, Batal" ditekan atau SweetAlert ditutup
                // Lakukan tindakan terkait pembatalan
            }
        });
    }
</script>

@endpush --}}
