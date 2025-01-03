<div>
    @slot('icon') bx bx-user @endslot
    <div>
        @slot('icon') bx bx-store @endslot
        <div class="px-5">
           
            <div class="relative mx-16 mt-16 rounded-md  text-sm md p-3 ">
                <div class="absolute -top-8 right-32  bg-gray-100 rounded-full  place-self-center border-b-4 text-gray-900  border-gray-300 w-4/6">
                    <div class="flex capitalize ms-2 py-1  "> <i class="bx bx-user border text-gray-200 bg-gray-800 p-3 rounded-full"></i> <h5 class="text-center w-full ms-2 content-center font-semibold">User {{ $user->name  }} Detail</h5></div>
                </div>
                <div class="absolute z-40 me-5 bottom-16 right-10  rounded-full place-self-center border bg-gradient-to-br from-indigo-500 via-purple-500 to-pink-500">
                    <div class="relative group">
                        <a wire:navigate href="/users/{{ $user->email }}/edit"><i class="absolute cursor-pointer group-hover:-translate-x-[75px] transition-all duration-700 hapus left-0 bx bx-edit  text-green-200 bg-green-800 p-4 rounded-full text-3xl"></i></a>
                        <i onclick="confirmDelete()" class="absolute cursor-pointer group-hover:-translate-y-[75px] transition-all duration-700 hapus left-0 bx bx-trash  text-red-200 bg-red-800 p-4 rounded-full text-3xl"></i>
                         <i class="absolute cursor-pointer left-0 bx bx-cog animate-spin text-sky-200 bg-gray-800 p-4 rounded-full text-3xl   from-indigo-500 via-purple-500 to-pink-500"></i>
                    </div>
                </div>
                <div class="flex px-2 mt-4">                    
                    <div class="w-1/3 transition-all duration-500 hover:scale-105 bg-gray-600 from-indigo-500 via-purple-500 to-pink-500 mb-4 mt-6 rounded-full ">
                        <img src="/assets/{{ $user->identify->foto }}" alt="" class=" w-full aspect-square object-cover  rounded-full shadow-sm border-[6px] border-transparent">
                    </div>
                    <div class="w-2/3  relative px-2 py-10">
                        <div class="transition-all duration-500 flex absolute bg-gray-100 hover:scale-105 -left-[70px] top-0 justify-between w-full border-2 border-gray-300 mb-2 py-2 px-5 rounded-full">
                            <p class="text-start"><i class="-ms-3 bg-gray-600 text-white bx bxs-business p-2  border rounded-full border-gray-400 -m-1 me-2"></i> Hotel</p>
                            <p class="text-end font-semibold">{{ ($user->permissions->first()) ? $user->permissions->first()->name : 'No'}}</p>
                        </div>
                        <div class="transition-all duration-500 flex absolute bg-gray-100 hover:scale-105 top-[50px] -left-[20px] justify-between w-full border-2 border-gray-300 mb-2 py-2 px-5 rounded-full">
                            <p class="text-start"><i class="-ms-3 bg-gray-600 text-white bx bx-envelopebx bxs-info-circle p-2  border rounded-full border-gray-400 -m-1 me-2"></i>Status</p>
                            <p class="text-end font-semibold">{{ $user->status }}</p>
                        </div>
                        <div class="transition-all duration-500 flex absolute bg-gray-100 hover:scale-105 top-[100px]  left-[4px] justify-between w-full border-2 border-gray-300 mb-2 py-2 px-5 rounded-full">
                            <p class="text-start"><i class="-ms-3 bg-gray-600 text-white bx bxs-user p-2  border rounded-full border-gray-400 -m-1 me-2"></i>Name</p>
                            <p class="text-end font-semibold">{{ $user->name }}</p>
                        </div>
                        <div class="transition-all duration-500 flex absolute bg-gray-100 hover:scale-105 top-[150px]  left-[10px] justify-between w-full border-2 border-gray-300 mb-2 py-2 px-5 rounded-full">
                            <p class="text-start"> <i class="-ms-3 bg-gray-600 text-white bx bxs-envelope p-2  border rounded-full border-gray-400 -m-1 me-2"></i> Email</p>
                            <p class="text-end font-semibold">{{ $user->email }}</p>
                        </div>
                        <div class="transition-all duration-500 flex absolute bg-gray-100 hover:scale-105 top-[200px]  left-[5px] justify-between w-full border-2 border-gray-300 mb-2 py-2 px-5 rounded-full">
                            <p class="text-start"><i class="-ms-3 bg-gray-600 text-white bx bxs-phone p-2  border rounded-full border-gray-400 -m-1 me-2"></i>No Telp</p>
                            <p class="text-end font-semibold">{{ $user->identify->nomor_hp }}</p>
                        </div>
                        <div class="transition-all duration-500 flex absolute bg-gray-100 hover:scale-105 top-[250px]  -left-[20px] justify-between w-full border-2 border-gray-300 mb-2 py-2 px-5 rounded-full">
                            <p class="text-start"> <i class="-ms-3 bg-gray-600 text-white bx bxs-add-to-queue p-2  border rounded-full border-gray-400 -m-1 me-2"></i> Created </p>
                            <p class="text-end font-semibold">{{ $user->updated_at->format('d F Y') }}</p>
                        </div>
                        <div class="transition-all duration-500 flex absolute bg-gray-100 hover:scale-105 top-[300px]  -left-[60px] justify-between w-full border-2 border-gray-300 mb-2 py-2 px-5 rounded-full">
                            <p class="text-start"><i class="-ms-3 bg-gray-600 text-white bx bxs-edit-alt p-2  border rounded-full border-gray-400 -m-1 me-2"></i> Updated </p>
                            <p class="text-end font-semibold">{{ $user->created_at->format('d F Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="pt-4  mx-32 gap-3">
                <div class="border-2 flex justify-center font-semibold mt-10 relative pt-10 ">   
                    <div class="absolute text-sm -top-8 -right-1  bg-gray-100 rounded-l-full  place-self-center border-b-4 text-gray-900  border-gray-300 w-5/6">
                        <div class="flex capitalize ms-2 py-1  "> <i class="bx bx-history border text-gray-200 bg-gray-800 p-3 rounded-full"></i> <h5 class="text-center w-full ms-2 content-center font-semibold"> Log System</h5></div>
                    </div>
                    <div class="flex justify-between w-full p-5">
                        <p>Coming Soon</p>
                    </div>
                </div>
            </div>
        </div>    
        @push('script')
            <script>
                 function confirmDelete(){
    
                    Swal.fire({
                            title: "Are you sure?",
                            text: "Delete {{ $user->name }} user ? all the subuser and booking data will be deleted!",
                            icon: "warning",
                            showCancelButton: !0,
                            confirmButtonColor: "#34c38f",
                            cancelButtonColor: "#f46a6a",
                            confirmButtonText: "Yes, change it!"
                        }).then(function (t) {
                            if(t.value){
                                Swal.fire({
                                        title: "Input Your Password",
                                        input: "password",
                                        showCancelButton: !0,
                                        confirmButtonText: "Submit",
                                        showLoaderOnConfirm: !0,
                                        confirmButtonColor: "#556ee6",
                                        cancelButtonColor: "#f46a6a",
                                        preConfirm: function (n) {
                                            @this.delete(n)
                                        },
                                        allowOutsideClick: !1
                                    })
                            }
                        })
                     }
                     Livewire.on('passwordsalah', (message) => {
                        Swal.fire(
                                {title: "Cancelled", text: "The password you entered is incorrect :)", icon: "error"}
                            )
                    })
            </script>
        @endpush
    </div>
    
</div>
