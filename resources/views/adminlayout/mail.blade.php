@include('adminlayout.adminincludes.header')
@include('adminlayout.adminincludes.navbar')


<!-- Begin Page Content -->
<div class="container">
  <div class="row">
      <div class="col-lg-12">
         <h4 class="text-center">Mails</h4>
  <table class="table ">
     <tr>
        <th>ID</th>
        <th>First name</th>
        <th>last name</th>
        <th>email</th>
        <th>mobile</th>
        <th>company name</th>
        <th>project detail</th>
           <th>Date</th>
     </tr>
  <tbody>
@foreach ($contacts as $mail)
  <tr>
    <td>{{ $mail->id }}</td>
    <td>{{ $mail->f_name }}</td>
     <td>
         {{ $mail->l_name }}
     </td>
    <td>{{ $mail->email }}</td>
    <td>{{ $mail->mobile }}</td>
    <td>{{ $mail->company_name }}</td> <!-- Assuming 'company_name' means service -->
    <td>{{ $mail->project_detail }}</td>
    <td>{{ $mail->created_at->format('d-m-Y') }}</td>
  </tr>
@endforeach
</tbody>
  </table>

      </div>
  </div>
  </div>

  <!-- Content Row -->








@include('adminlayout.adminincludes.scripts')
@include('adminlayout.adminincludes.footer')

