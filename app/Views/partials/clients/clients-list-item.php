<!-- element tabeli na liście klientów -->

<tr class="customers-list-item"
    id="customers-list-item-<?= $clientData['id'] ?>"
    data-id="<?= $clientData['id'] ?>"
    onclick="window.location.href='/customer?id=<?= $clientData['id'] ?>'" 
> <!-- ^^^^ kliknięcie przekieruje na stronę klienta ^^^^ -->
  <td><?= htmlspecialchars($clientData['id']) ?></td>
  <td><?= htmlspecialchars($clientData['company_name']) ?></td>
  <td><?= htmlspecialchars($clientData['address']) ?></td>
  <td><?= htmlspecialchars($clientData['nip']) ?></td>
  
  <td><?= htmlspecialchars($clientData['contact_person']) ?></td>
  <td><?= htmlspecialchars($clientData['phone']) ?></td>
  <td><?= htmlspecialchars($clientData['email']) ?></td>

  <td><?= htmlspecialchars($clientData['industry']) ?></td>
  <td><?= htmlspecialchars($clientData['cooperation_status']) ?></td>
  <td><?= htmlspecialchars($clientData['category']) ?></td>
  <td><?= htmlspecialchars($clientData['potential']) ?></td>
</tr>