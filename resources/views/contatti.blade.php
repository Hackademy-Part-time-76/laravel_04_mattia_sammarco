<x-layout>
    <h1 class="text-white text-center fw-bold">CONTATTACI</h1>
    <section>
        <div class="container mt-5  gap-5">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form class="row g-3" action="{{ route('sendform') }}" method="POST">
                @csrf
                <div class="col-md-4">
                    <label for="validationServer01" class="form-label text-white">Nome</label>
                    <input type="text" class="form-control " value="{{ old('firstname') }}" name="firstname"
                        required id="exampleFormControlInput1">
                    <div class="valid-feedback">
                        Looks good!
                    </div>
                </div>
                <div class="col-md-4">
                    <label for="validationServer02" class="form-label  text-white"> Cognome</label>
                    <input type="text" class="form-control " value="{{ old('lastname') }}" name="lastname"
                        required id="exampleFormControlInput1">
                    <div class="valid-feedback">
                        Looks good!
                    </div>
                </div>
                <div class="col-md-4">
                    <label for="validationServer02" class="form-label  text-white">Numero di telefono</label>
                    <input type="number" class="form-control" value="{{ old('telefono') }}" name="telefono"
                        required id="exampleFormControlInput1">
                    <div class="valid-feedback">
                        Looks good!
                    </div>
                </div>
                <div class="col-md-9">
                    <label for="validationServerUsername" class="form-label  text-white">Email</label>
                    <div class="mb-3">
                        <input type="text" class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" name="email" required id="exampleFormControlInput1"
                            placeholder="info@aulab.it">
                        @error('email')
                            <div class="alert alert-danger" role="alert">
                                L'email deve essere corretta!
                            </div>
                        @enderror
                    </div>
                </div>
                <div class= "col-12 mb-3">
                    <label for="exampleFormControlTextarea1" class="form-label  text-white">Cosa vuori dirci?</label>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" value="{{ old('body') }}"
                        name="body"></textarea>
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input is-invalid" type="checkbox" value="" id="invalidCheck3"
                            aria-describedby="invalidCheck3Feedback" required>
                        <label class="form-check-label" for="invalidCheck3">
                            Agree to terms and conditions
                        </label>
                        <div id="invalidCheck3Feedback" class="invalid-feedback">
                            You must agree before submitting.
                        </div>
                    </div>
                </div>
                <div class="ms-3 gap-3">
                    <button class="btn btn-info" type="submit">Invia</button>
                    <button class="btn btn-warning" type="reset">Reset</button>
                </div>
            </form>
        </div>
    </section>
</x-layout>
