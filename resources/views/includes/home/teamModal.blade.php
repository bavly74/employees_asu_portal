<div class="modal fade" id="teamModal-{{ $row->id }}" tabindex="-1" aria-labelledby="popUpLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header en:flex-row ar:flex-row-reverse">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-4">
                        <img src="{{ asset('/storage/' . $row->image) }}" class="mx-auto" alt="popUp Image">
                    </div>
                    <div class="col-lg-8">
                        <h4 class="font-bold capitalize mb-0" style="color: var(--main--color)">{{
                            $row->{localized('name')} }}</h4>
                        <p class="mb-0 capitalize">{{ $row->{localized('position')} }}</p>
                        <hr>
                        <div>
                            {!! $row->{localized('body')} !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>