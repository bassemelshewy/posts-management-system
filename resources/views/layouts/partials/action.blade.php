<div class="dropdown">
    <a class="cursor-pointer" id="dropdownTable" role="button" aria-haspopup="true" aria-expanded="false" data-toggle="dropdown">
        <i class="fa fa-ellipsis-v text-secondary" aria-hidden="true"></i>
    </a>
    <ul class="dropdown-menu px-2 py-3 ms-sm-n4 ms-n5" aria-labelledby="dropdownTable">
        <li>
            <a class="dropdown-item text-warning" href="{{ route($editRoute, $id) }}">Edit</a>
        </li>
        <li>
            <form method="POST" action="{{ route($deleteRoute, $id) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="dropdown-item text-danger" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
        </li>
    </ul>
</div>
