@props(['url'])
<tr>
    <td class="header">
        <a href="{{ $url }}" style="display: inline-block;">
            <img src="{{ image('logos/fa/logo.png') }}" class="logo" alt="{{ config('app.name') }}">
        </a>
    </td>
</tr>