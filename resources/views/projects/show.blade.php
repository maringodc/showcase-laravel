@extends('layouts.base')

@section('content')

    <div>
        <div>
        <h2>Project details:</h2>
        </div>
        <div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
            <table  class="table-auto">
                <tr class="border-b border-b-gray-600">
                    <th class="py-2 px-4 border-r border-r-gray-600">
                        Titel:
                    </th>
                    <td class="py-2 px-4">
                        {{ $project->title }}
                    </td>
                </tr>
                <tr class="border-b border-b-gray-600">
                    <th class="py-2 px-4 border-r border-r-gray-600">
                        Omschrijving:
                    </th>
                    <td class="py-2 px-4">
                        {{ $project->description }}
                    </td>
                </tr>
            </table>
        </div>
    </div>

@endsection
