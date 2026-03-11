<table class="table table-responsive table-sm">
    <tbody>
        <tr>
            <td>आंगनबाड़ी कार्यकत्री का नाम</td>
            <td><?= $_SESSION['aww_name'] ?></td>
        </tr>
        <tr>
            <td>वर्तमान में तैनात
                आंगनबाडी केंद्र का नाम-</td>
            <td><?= $_SESSION['awc'] ?></td>
        </tr>
        <tr>
            <td>जन्म तिथि (y-m-d)-</td>
            <td><?= $_SESSION['aww_dob'] ?></td>
        </tr>
        <tr>
            <td>उम्र-</td>
            <td><?= $_SESSION['age'] ?></td>
        </tr>
        <tr>
            <td>आंगनबाड़ी कार्यकर्त्री के पद पर योगदान तिथि-</td>
            <td><?= $_SESSION['aww_doj'] ?></td>
        </tr>
        <tr>
            <td>सेवा अवधि-</td>
            <td><?= $_SESSION['serv_per'] ?></td>
        </tr>
    </tbody>
</table>