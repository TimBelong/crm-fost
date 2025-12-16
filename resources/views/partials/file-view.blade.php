@php use App\Models\Files; @endphp
@php
    /**
     * @var Files $file
     */
@endphp

@if ($file->extension == 'pdf')
    <embed src="{{ $file->getUrl() }}" type="application/pdf" height="600px" width="100%">
@elseif ($file->extension == 'png' || $file->extension == 'jpg' || $file->extension == 'jpeg')
    <img src="<?= $file->getUrl() ?>" alt="{{ $file->getName() }}"
         style="width: 100%; display: block; margin-left: auto; margin-right: auto"/>
@endif