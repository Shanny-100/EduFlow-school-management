import { useMemo, useState } from 'react';
import { Pressable, ScrollView, StyleSheet, Text, TextInput, View } from 'react-native';
import { SafeAreaView } from 'react-native-safe-area-context';

import { Avatar, Card, PageHeader, SectionTitle, colors } from '../../src/components/ui';
import { getStudents } from '../../src/lib/database';

const filters = ['All', 'Active', 'Pending'] as const;

export default function StudentsScreen() {
  const [query, setQuery] = useState('');
  const [filter, setFilter] = useState<(typeof filters)[number]>('All');
  const students = useMemo(() => getStudents(), []);
  const filtered = useMemo(
    () =>
      students.filter((student) => {
        const status = student.status === 'Active' ? 'Active' : 'Pending';
        const matchesFilter = filter === 'All' || status === filter;
        const haystack = `${student.first_name} ${student.last_name} ${student.admission_no} ${student.class_name}`.toLowerCase();
        return matchesFilter && haystack.includes(query.toLowerCase());
      }),
    [filter, query, students],
  );

  return (
    <SafeAreaView style={styles.safe} edges={['top']}>
      <ScrollView contentContainerStyle={styles.content} keyboardShouldPersistTaps="handled" showsVerticalScrollIndicator={false}>
        <PageHeader greeting="YOUR SCHOOL COMMUNITY" name="Students" />
        <Text style={styles.intro}>Manage student records, classes and enrollment.</Text>
        <View style={styles.summary}><View><Text style={styles.summaryValue}>{students.length}</Text><Text style={styles.summaryLabel}>ENROLLED STUDENTS</Text></View><View style={styles.summaryDivider} /><View><Text style={styles.summaryValue}>24</Text><Text style={styles.summaryLabel}>NEW THIS TERM</Text></View><View style={styles.summaryAccent}><Text style={styles.summaryAccentText}>+ 1.9%</Text></View></View>
        <View style={styles.search}><Text style={styles.searchIcon}>⌕</Text><TextInput value={query} onChangeText={setQuery} placeholder="Search students or ID..." placeholderTextColor="#A1A6B4" style={styles.searchInput} accessibilityLabel="Search students" returnKeyType="search" /></View>
        <View style={styles.filters}>{filters.map((item) => <Pressable key={item} onPress={() => setFilter(item)} style={[styles.filter, filter === item && styles.filterSelected]}><Text style={[styles.filterText, filter === item && styles.filterTextSelected]}>{item}{item === 'All' ? `  ${students.length}` : item === 'Active' ? `  ${students.filter((student) => student.status === 'Active').length}` : `  ${students.filter((student) => student.status !== 'Active').length}`}</Text></Pressable>)}</View>
        <SectionTitle title="Recently updated" action="Sort · A–Z" />
        <Card style={styles.list}>{filtered.map((student, index) => {
          const status = student.status === 'Active' ? 'Active' : 'Pending';
          const initials = `${student.first_name?.charAt(0) ?? ''}${student.last_name?.charAt(0) ?? ''}`.toUpperCase();
          return (
            <View key={student.student_id} style={[styles.studentRow, index < filtered.length - 1 && styles.border]}>
              <Avatar initials={initials} color="#ECEBFF" textColor="#655ED7" size={42} />
              <View style={styles.studentInfo}><Text style={styles.studentName}>{student.first_name} {student.last_name}</Text><Text style={styles.studentMeta}>{student.admission_no} · {student.class_name ?? 'No class assigned'}</Text></View>
              <View style={styles.studentTail}><View style={[styles.statusDot, status === 'Pending' && styles.pendingDot]} /><Text style={[styles.statusText, status === 'Pending' && styles.pendingText]}>{status}</Text><Text style={styles.more}>···</Text></View>
            </View>
          );
        })}{filtered.length === 0 ? <Text style={styles.noResults}>No students match your search.</Text> : null}</Card>
        <Text style={styles.listFoot}>Showing {filtered.length} of {students.length} students</Text>
      </ScrollView>
    </SafeAreaView>
  );
}

const styles = StyleSheet.create({ safe: { flex: 1, backgroundColor: colors.background }, content: { paddingHorizontal: 20, paddingTop: 10, paddingBottom: 30 }, intro: { color: '#8A91A2', fontSize: 11, marginTop: 7, marginBottom: 18 }, summary: { flexDirection: 'row', alignItems: 'center', backgroundColor: '#5B55D9', borderRadius: 16, padding: 15, marginBottom: 17 }, summaryValue: { color: '#FFF', fontSize: 20, fontWeight: '800' }, summaryLabel: { color: '#D2D0FF', fontSize: 8, fontWeight: '700', letterSpacing: 0.7, marginTop: 4 }, summaryDivider: { width: 1, height: 31, backgroundColor: '#817CE8', marginHorizontal: 20 }, summaryAccent: { marginLeft: 'auto', backgroundColor: '#716BE2', borderRadius: 8, paddingHorizontal: 8, paddingVertical: 5 }, summaryAccentText: { color: '#E0FFEF', fontSize: 9, fontWeight: '700' }, search: { backgroundColor: '#FFF', height: 46, borderColor: '#EAECF2', borderWidth: 1, borderRadius: 12, flexDirection: 'row', alignItems: 'center', paddingHorizontal: 12, marginBottom: 13 }, searchIcon: { fontSize: 22, color: '#8F96A7', marginRight: 7 }, searchInput: { flex: 1, color: '#30344D', fontSize: 11, minHeight: 44 }, filters: { flexDirection: 'row', gap: 7, marginBottom: 22 }, filter: { paddingHorizontal: 12, paddingVertical: 8, borderRadius: 9, backgroundColor: '#FFF', borderColor: '#ECEEF3', borderWidth: 1 }, filterSelected: { backgroundColor: '#F0EEFF', borderColor: '#D2CFFF' }, filterText: { color: '#858C9D', fontSize: 9, fontWeight: '700' }, filterTextSelected: { color: '#5B55D9' }, list: { paddingHorizontal: 12, paddingVertical: 2 }, studentRow: { flexDirection: 'row', alignItems: 'center', gap: 10, paddingVertical: 12 }, border: { borderBottomWidth: 1, borderColor: '#F0F1F5' }, studentInfo: { flex: 1 }, studentName: { color: '#2B2F49', fontSize: 11, fontWeight: '800' }, studentMeta: { color: '#999EAC', fontSize: 8, marginTop: 5 }, studentTail: { alignItems: 'center', flexDirection: 'row', gap: 4 }, statusDot: { height: 6, width: 6, borderRadius: 3, backgroundColor: '#49B88B' }, pendingDot: { backgroundColor: '#E5A544' }, statusText: { color: '#499879', fontSize: 8, fontWeight: '700' }, pendingText: { color: '#C18734' }, more: { color: '#AEB3C0', marginLeft: 6, fontSize: 15 }, noResults: { textAlign: 'center', color: '#8A91A2', fontSize: 11, paddingVertical: 26 }, listFoot: { textAlign: 'center', color: '#A1A6B3', fontSize: 9, marginTop: 12 },
});
