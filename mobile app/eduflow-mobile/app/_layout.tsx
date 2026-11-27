import { Stack, usePathname, useRouter } from 'expo-router';
import { StatusBar } from 'expo-status-bar';
import { Pressable, StyleSheet, Text, View } from 'react-native';
import { SafeAreaProvider, useSafeAreaInsets } from 'react-native-safe-area-context';

const tabs = [
  { route: '/dashboard', label: 'Home', icon: '⌂' },
  { route: '/students', label: 'Students', icon: '♙' },
  { route: '/classes', label: 'Classes', icon: '▦' },
  { route: '/attendance', label: 'Attendance', icon: '✓' },
  { route: '/payments', label: 'Payments', icon: '$' },
] as const;

function BottomNavigation() {
  const pathname = usePathname();
  const router = useRouter();
  const insets = useSafeAreaInsets();
  if (pathname === '/') return null;

  return (
    <View style={[styles.nav, { paddingBottom: Math.max(insets.bottom, 10) }]}>
      {tabs.map((tab) => {
        const active = pathname === tab.route;
        return (
          <Pressable
            key={tab.route}
            accessibilityRole="tab"
            accessibilityState={{ selected: active }}
            accessibilityLabel={tab.label}
            onPress={() => router.navigate(tab.route)}
            style={styles.navItem}
          >
            <Text style={[styles.navIcon, active && styles.navIconActive]}>{tab.icon}</Text>
            <Text numberOfLines={1} style={[styles.navLabel, active && styles.navLabelActive]}>{tab.label}</Text>
          </Pressable>
        );
      })}
    </View>
  );
}

export default function RootLayout() {
  return (
    <SafeAreaProvider>
      <StatusBar style="dark" />
      <View style={styles.root}>
        <Stack screenOptions={{ headerShown: false, contentStyle: { backgroundColor: '#F6F7FB' } }}>
          <Stack.Screen name="index" />
          <Stack.Screen name="dashboard" />
          <Stack.Screen name="students/index" />
          <Stack.Screen name="classes/index" />
          <Stack.Screen name="attendance/index" />
          <Stack.Screen name="payments/index" />
        </Stack>
        <BottomNavigation />
      </View>
    </SafeAreaProvider>
  );
}

const styles = StyleSheet.create({
  root: { flex: 1, backgroundColor: '#F6F7FB' },
  nav: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-around',
    backgroundColor: '#FFFFFF',
    borderTopWidth: 1,
    borderTopColor: '#EEF0F5',
    paddingTop: 9,
    paddingHorizontal: 5,
  },
  navItem: { flex: 1, alignItems: 'center', gap: 3, minHeight: 45 },
  navIcon: { color: '#98A0B3', fontSize: 20, lineHeight: 23, fontWeight: '700' },
  navIconActive: { color: '#5B55D9' },
  navLabel: { color: '#9299AA', fontSize: 10, fontWeight: '600' },
  navLabelActive: { color: '#514BCB' },
});
