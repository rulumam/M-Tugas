@extends('layouts/app')

@section('content')

    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-tasks mr-2"></i>
        {{ $title }}
    </h1>

        <div class="card">
            <div class="card-header bg-warning">
              
                    <a href="{{ route('tugas') }}" class="btn btn-sm btn-success">
                        <i class="fas fa-arrow-left mr-2"></i>
                        kembali
                    </a>
              
                 
            </div>
            <div class="card-body">
            <form action="{{ route('tugasUpdate', $tugas->id) }}" method="POST">
    @csrf
    @method('PUT')
                

               <div class="row mb-2">
                     <div class="col-12 mb-2">
                        <label class="form-label">
                            <span class="text-danger">*</span>
                            Nama :
                        </label>
                        <input type="text" value="{{ $tugas->user->nama }}" class="form-control" disabled>
                       
                    </div>
               </div>

               <div class="row mb-2">
                    <div class="col-xl-12 mb-2">
                        <label class="form-label">
                            <span class="text-danger">*</span>
                            Tugas :
                        </label>
                        <textarea name="tugas" rows="5" class="form-control @error('tugas') is-invalid                           
                        @enderror">{{ $tugas->tugas }}</textarea>
                        @error('tugas')                           
                            <small class="text-danger">
                                {{ $message }}
                            </small>                           
                        @enderror
                    </div>
                </div>
               
               
                    <!-- <div class="col-xl-6">
                        <label class="form-label">
                            <span class="text-center">*</span>
                            Tugas :
                        </label>
                        <input type="email" name="email" class="form-control 
                        @error('email') is-invalid                           
                        @enderror" value="{{ old('email') }}">
                             @error('email')
                            <small class="text-danger">
                                {{ $message }}
                            </small>                           
                        @enderror
                    </div> -->
                

                 <!-- <div class="row mb-2">
                     <div class="col-12 mb-2">
                        <label class="form-label">
                            <span class="text-center">*</span>
                            Jabatan :
                        </label>
                        <select name="jabatan" class="form-control
                        @error('jabatan') is-invalid                           
                        @enderror">
                            <option selected disabled>--Pilih Jabatan--</option>
                            <option value="Admin">Admin</option>
                            <option value="Karyawan">Karyawan</option>
                        </select>
                         @error('jabatan')
                            <small class="text-danger">
                                {{ $message }}
                            </small>                           
                        @enderror
                    </div>
               </div> -->
                
               <div class="row mb-2">
               <div class="col-xl-6 mb-2">
                        <label class="form-label">
                            <span class="text-danger">*</span>
                            Tanggal Mulai :
                        </label>
                        <input type="date" name="tanggal_mulai" class="form-control
                        @error('tanggal_mulai') is-invalid                           
                        @enderror" value="{{ $tugas->tanggal_mulai }}">                      
                       
                        @error('tanggal_mulai')
                            <small class="text-danger">
                                {{ $message }}
                            </small>                           
                        @enderror
                    </div>
                    
                                <div class="col-xl-6 mb-2">
                                    <label class="form-label">
                                        <span class="text-danger">*</span>
                                        Tanggal Selesai:
                                    </label>
                                    <input type="date" name="tanggal_selesai" class="form-control
                                    @error('tanggal_selesai') is-invalid                           
                        @enderror" value="{{ $tugas->tanggal_selesai }}">
                                </div>
                                @error('tanggal_selesai')
                            <small class="text-danger">
                                {{ $message }}
                            </small>                           
                        @enderror
                            </div>
                            
                            <div>
                                <button type="submit" class="btn btn-sm btn-warning btn-edit">
                                    <i class="fas fa-edit mr-2"> Edit</i>
                                </button>
                            </div>
                            </form>
                        </div>
                                
        </div>
@endsection
